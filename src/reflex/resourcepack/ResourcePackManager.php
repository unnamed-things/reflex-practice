<?php

declare(strict_types=1);

namespace reflex\resourcepack;

use reflex\Reflex;
use reflex\configuration\Configuration;
use pocketmine\resourcepacks\ZippedResourcePack;
use pocketmine\scheduler\ClosureTask;
use RuntimeException;
use ZipArchive;
use function gettype;
use function is_string;
use function md5;
use function strlen;

final class ResourcePackManager {
    private ResourcePackEncrypter $encrypter;
    private string $encryption_key;

    public function __construct(private readonly Reflex $plugin) {
        $this->encrypter = new ResourcePackEncrypter($plugin->getDataFolder(), $plugin->getLogger());
       
        
        $encryption_key = Configuration::getSettings()['resourcepack-encryption-key'];
        is_string($encryption_key) || throw new RuntimeException("Encryption key must be a string (received " . gettype($encryption_key) . ")");
        strlen($encryption_key) === 32 || throw new RuntimeException("Encryption key must be 32 digits in length (received " . strlen($encryption_key) . ")");
        $this->encryption_key = $encryption_key;

        if (Configuration::getSettings()['auto-encrypt-packs']) {
            $plugin->getScheduler()->scheduleDelayedTask(new ClosureTask($this->encryptLoadedPacks(...)), 1);
        }
    }

    public function createEncryptionKeyForFile(string $path, string $contents): string {
        return md5($path . $contents);
    }

    private function encryptLoadedPacks(): void {
        $manager = $this->plugin->getServer()->getResourcePackManager();
        $stack = $manager->getResourceStack();

        $file_encryption_keygen = $this->createEncryptionKeyForFile(...);

        foreach ($stack as $index => $pack) {
            if ($manager->getPackEncryptionKey($pack->getPackId()) !== null) {
                continue;
            }

            if (!($pack instanceof ZippedResourcePack)) {
                $this->plugin->getLogger()->warning("Resource Pack {$pack->getPackName()} is not a zipped resource pack and will not be encrypted");
                continue;
            }

            $archive = new ZipArchive();
            $archive->open($pack->getPath());
            $encrypted_pack_info = $this->encrypter->encryptZip($archive, $this->encryption_key, $file_encryption_keygen);
            $stack[$index] = $encrypted_pack_info->pack;
            $manager->setPackEncryptionKey($encrypted_pack_info->pack->getPackId(), $this->encryption_key);
            $this->plugin->getLogger()->debug("Successfully encrypted resource pack {$encrypted_pack_info->pack->getPackName()} [{$encrypted_pack_info->pack->getPackId()}] (path: {$encrypted_pack_info->pack->getPath()})");
        }

        $manager->setResourceStack($stack);
    }

    public function getEncrypter(): ResourcePackEncrypter {
        return $this->encrypter;
    }

    public function getEncryptionKey(): string {
        return $this->encryption_key;
    }
}