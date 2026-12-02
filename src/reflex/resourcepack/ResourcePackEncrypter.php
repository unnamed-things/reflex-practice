<?php

declare(strict_types=1);

namespace reflex\resourcepack;

use Closure;
use DirectoryIterator;
use InvalidArgumentException;
use JsonException;
use Logger;
use pocketmine\resourcepacks\ZippedResourcePack;
use pocketmine\utils\BinaryStream;
use pocketmine\utils\Filesystem;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use Symfony\Component\Filesystem\Path;
use ZipArchive;
use function file_get_contents;
use function getmypid;
use function in_array;
use function is_string;
use function json_decode;
use function json_encode;
use function openssl_encrypt;
use function rename;
use function str_repeat;
use function strlen;
use function substr;
use function tempnam;
use function unlink;
use const JSON_THROW_ON_ERROR;
use const OPENSSL_RAW_DATA;

final class ResourcePackEncrypter {
    public const string MANIFEST_FILE = "manifest.json";
    public const array SKIP_ENCRYPTION = [self::MANIFEST_FILE, "pack_icon.png"];
    public const string TEMP_FILE_EXT = "rp-encrypter-temp";

    public function __construct(
        readonly public string $working_directory,
        readonly private ?Logger $logger = null
    ) {
        $this->cleanupTempFiles();
    }

    public function cleanupTempFiles(): void {
        foreach (new DirectoryIterator($this->working_directory) as $file) {
            if ($file->isFile() && $file->getExtension() === self::TEMP_FILE_EXT) {
                $path = $file->getPathname();
                if (!unlink($path)) {
                    $relative_path = Path::makeRelative($path, $this->working_directory);
                    $this->logger?->warning("Failed to unlink unnecessary file $relative_path");
                }
            }
        }
    }

    public function encryptZip(ZipArchive $pack, string $encryption_key, Closure $file_encryption_keygen): EncryptedResourcePackInfo {
        $pid = getmypid();
        $pid !== false || throw new RuntimeException("Failed to retrieve process ID");
        $temp_path = Path::join($this->working_directory, "temp" . $pid);
        Filesystem::recursiveUnlink($temp_path);
        $pack->extractTo($temp_path) || throw new RuntimeException("Failed to unpack resource pack");
        $result = $this->encrypt($temp_path, $encryption_key, $file_encryption_keygen);
        Filesystem::recursiveUnlink($temp_path);
        return $result;
    }

    public function encrypt(string $directory, string $encryption_key, Closure $file_encryption_keygen): EncryptedResourcePackInfo {
        strlen($encryption_key) === 32 || throw new InvalidArgumentException("A 32-byte encryption key must be supplied");

        $manifest_dir = null;
        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory)) as $file) {
            if ($file->isFile() && $file->getFilename() === self::MANIFEST_FILE) {
                $manifest_dir = $file->getPath();
                break;
            }
        }
        $manifest_dir !== null || throw new InvalidArgumentException("No manifest.json found");

        $encrypted_pack_path = tempnam($this->working_directory, "RPE");
        $encrypted_pack_path !== false || throw new RuntimeException("Failed to create temporary file to store encrypted resource pack");
        rename($encrypted_pack_path, $encrypted_pack_path . "." . self::TEMP_FILE_EXT) || throw new RuntimeException("Failed to rename temporary file to store encrypted resource pack");
        $encrypted_pack_path .= "." . self::TEMP_FILE_EXT;

        $encrypted_zip = new ZipArchive();
        $encrypted_zip->open($encrypted_pack_path, ZipArchive::OVERWRITE) === true || throw new RuntimeException("Failed to create zip archive");

        $path_key_list = [];
        $pack_uuid = null;
        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($manifest_dir)) as $file) {
            if (!$file->isFile()) {
                continue;
            }

            $path = $file->getPathname();
            $contents = file_get_contents($path);
            $contents !== false || throw new RuntimeException("Failed to read file contents (path: $path)");

            $relative_path = Path::makeRelative($path, $manifest_dir);
            if ($relative_path === self::MANIFEST_FILE) {
                try {
                    $data = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException) {
                    throw new InvalidArgumentException("Failed to parse manifest.json file");
                }
                isset($data["header"]["uuid"]) || throw new InvalidArgumentException("manifest.json must define pack UUID");
                is_string($data["header"]["uuid"]) || throw new InvalidArgumentException("Improper UUID definition in manifest.json");
                strlen($data["header"]["uuid"]) === 36 || throw new InvalidArgumentException("Improper UUID definition in manifest.json");
                $pack_uuid = $data["header"]["uuid"];
            }

            if (in_array($relative_path, self::SKIP_ENCRYPTION, true)) {
                $encrypted_zip->addFromString($relative_path, $contents);
                continue;
            }

            $key = $file_encryption_keygen($path, $contents);
            strlen($key) === 32 || throw new InvalidArgumentException("A 32-byte key must be supplied by the keygen");
            $iv = substr($key, 0, 16);
            $encrypted_contents = openssl_encrypt($contents, "aes-256-cfb8", $key, OPENSSL_RAW_DATA, $iv);
            $encrypted_zip->addFromString($relative_path, $encrypted_contents);

            $path_key_list[] = ["path" => $relative_path, "key" => $key];
        }

        $pack_uuid !== null || throw new RuntimeException("Failed to read pack UUID");

        try {
            $path_key_list_json = json_encode(["content" => $path_key_list], JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new RuntimeException("Failed to compile contents.json file");
        }

        $stream = new BinaryStream();
        $stream->put(str_repeat("\x00", 4));
        $stream->put("\xfc\xb9\xcf\x9b");
        $stream->put(str_repeat("\x00", 8));
        $stream->put("\x24");
        $stream->put($pack_uuid);
        $stream->put(str_repeat("\x00", 256 - strlen($stream->getBuffer())));
        $iv = substr($encryption_key, 0, 16);
        $stream->put(openssl_encrypt($path_key_list_json, "aes-256-cfb8", $encryption_key, OPENSSL_RAW_DATA, $iv));
        $encrypted_zip->addFromString("contents.json", $stream->getBuffer());

        $encrypted_zip->close();
        return new EncryptedResourcePackInfo(new ZippedResourcePack($encrypted_pack_path), $encrypted_pack_path);
    }
}