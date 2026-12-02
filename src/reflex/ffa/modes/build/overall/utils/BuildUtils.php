<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\utils;

use reflex\ffa\modes\build\overall\item\BuildItems;
use reflex\Reflex;
use reflex\util\Translator;
use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;
use pocketmine\player\GameMode;
use reflex\player\PracticePlayer;

final class BuildUtils
{
    public const int MAX_ENTITY_TICKS = 200;
    public const int MAX_HEALTH = 20;
    public const int MAX_SATURATION = 20;

    private function __construct()
    {
    }

    public static function setPlayerSettings(PracticePlayer $player, GameMode $gameMode): void
    {
        $player->setGamemode($gameMode);
        $player->setAllowFlight(false);
        $player->setFlying(false);

        $player->setMaxHealth(self::MAX_HEALTH);
        $player->setHealth($player->getMaxHealth());

        $hungerManager = $player->getHungerManager();
        $hungerManager->setFood($hungerManager->getMaxFood());
        $hungerManager->setSaturation(self::MAX_SATURATION);

        $player->getXpManager()->setXpAndProgress(0, 0);
        $player->getInventory()->clearAll();
        $player->getOffHandInventory()->clearAll();
        $player->getArmorInventory()->clearAll();
        $player->getCursorInventory()->clearAll();
        $player->getCraftingGrid()->clearAll();
        $player->getEffects()->clear();
        $player->extinguish();
        $player->setNoClientPredictions(false);
    }

    public static function givePlayerItems(PracticePlayer $player): void
    {
        $inventory = $player->getInventory();
        $inventory->setItem(8, BuildItems::LEAVE()->setCustomName(Translator::translate('ffa.build.item.leave', $player)));
    }

    public static function createBoundingBox(Vector3 $vector3, float $expandBy = 0.5): AxisAlignedBB
    {
        return (new AxisAlignedBB(
            $vector3->getFloorX(),
            $vector3->getFloorY(),
            $vector3->getFloorZ(),
            $vector3->getFloorX(),
            $vector3->getFloorY(),
            $vector3->getFloorZ()
        ))->expand($expandBy, $expandBy, $expandBy);
    }
}
