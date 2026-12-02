<?php

declare(strict_types=1);

namespace reflex\skin;

use JsonException;
use reflex\Reflex;
use pocketmine\entity\Skin;
use pocketmine\network\mcpe\convert\TypeConverter;

class SkinManager
{
    private static ?Skin $skin = null;

    /**
     * @throws JsonException
     */
    public static function init(Reflex $plugin): void
    {
        $plugin->saveResource($imagePath = 'skins/default.png');
        $imagePath = $plugin->getDataFolder() . $imagePath;

        $skinData = self::fromImage(@imagecreatefrompng($imagePath));

        self::$skin = new Skin(
            'skin.' . basename($imagePath),
            $skinData,
            '',
            'geometry.humanoid.custom'
        );

        TypeConverter::getInstance()->setSkinAdapter(new PracticeSkinAdapter());
        $plugin->getServer()->getPluginManager()->registerEvents(new SkinListener(), $plugin);
    }

    public static function fromImage($image) : string{
    $skinbytes = "";
    for ($y = 0; $y < imagesy($image); $y++) {
      for ($x = 0; $x < imagesx($image); $x++) {
        $colorat = @imagecolorat($image, $x, $y);
        $a = ((~($colorat >> 24)) << 1) & 0xff;
        $r = ($colorat >> 16) & 0xff;
        $g = ($colorat >> 8) & 0xff;
        $b = $colorat & 0xff;
        $skinbytes .= chr($r) . chr($g) . chr($b) . chr($a);
      }
    }
    imagedestroy($image);

    return $skinbytes;
  }

    public static function getSkin(): ?Skin
    {
        return self::$skin;
    }

    public static function isInvalidSkin(Skin $skin): bool
    {
        $skinData = $skin->getSkinData();
        $skinSize = strlen($skinData);

        $minSize = 32 * 32 * 4;
        $maxSize = 64 * 64 * 4;

        $isInvisible = true;
        for ($i = 0; $i < $skinSize; $i += 4) {
            if (ord($skinData[$i + 3]) > 0) {
                $isInvisible = false;
                break;
            }
        }

        return $skinSize < $minSize || $skinSize > $maxSize || $isInvisible;
    }
}