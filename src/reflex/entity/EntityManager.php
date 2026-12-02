<?php

declare(strict_types=1);

namespace reflex\entity;

use pocketmine\data\bedrock\PotionTypeIdMap;
use pocketmine\data\bedrock\PotionTypeIds;
use pocketmine\data\SavedDataLoadingException;
use pocketmine\entity\EntityDataHelper;
use pocketmine\entity\EntityFactory;
use pocketmine\entity\projectile\SplashPotion;
use pocketmine\item\PotionType;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;
use reflex\entity\types\PracticeEnderPearl;
use reflex\entity\types\PracticeSplashPotion;
use reflex\entity\types\PracticeLightningBolt;
use reflex\entity\types\PracticeDeadPlayer;
use reflex\entity\types\PracticeFireball;

final class EntityManager
{
    public static function init(): void
    {
        $factory = EntityFactory::getInstance();

        $factory->register(
            PracticeEnderPearl::class,
            function (World $world, CompoundTag $nbt): PracticeEnderPearl {
                return new PracticeEnderPearl(
                    EntityDataHelper::parseLocation($nbt, $world),
                    null,
                    $nbt
                );
            },
            ['ThrownEnderpearl', 'minecraft:ender_pearl']
        );
        
        $factory->register(
            PracticeFireball::class,
            function (World $world, CompoundTag $nbt): PracticeFireball {
                return new PracticeFireball(
                    EntityDataHelper::parseLocation($nbt, $world),
                    null,
                    $nbt
                );
            },
            ['Fireball', 'minecraft:fireball']
        );
        
        $factory->register(
            PracticeLightningBolt::class,
            function (World $world, CompoundTag $nbt): PracticeLightningBolt {
                return new PracticeLightningBolt(
                    EntityDataHelper::parseLocation($nbt, $world),
                    null,
                    $nbt
                );
            },
            ['LightningBolt', 'minecraft:lightning_bolt']
        );
        
        $factory->register(
            PracticeDeadPlayer::class,
            function (World $world, CompoundTag $nbt): PracticeDeadPlayer {
                return new PracticeDeadPlayer(
                    EntityDataHelper::parseLocation($nbt, $world),
                    null,
                    $nbt
                );
            },
            ['DeadPlayer', 'reflex:dead_player']
        );

        $factory->register(
            PracticeSplashPotion::class,
            function (World $world, CompoundTag $nbt): PracticeSplashPotion {
                $potionType = PotionTypeIdMap::getInstance()->fromId(
                    $nbt->getShort(SplashPotion::TAG_POTION_ID, PotionTypeIds::WATER)
                );
                
                if (!$potionType instanceof PotionType) {
                    throw new SavedDataLoadingException('No such potion type');
                }
                
                return new PracticeSplashPotion(
                    EntityDataHelper::parseLocation($nbt, $world),
                    null,
                    $potionType,
                    $nbt
                );
            },
            ['ThrownPotion', 'minecraft:potion', 'thrownpotion']
        );
    }
}