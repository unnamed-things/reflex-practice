<?php

declare(strict_types=1);

namespace reflex\cosmetics\particle;

use reflex\cosmetics\particle\types\ParticleType;
use reflex\cosmetics\particle\types\HeartParticle;
use reflex\cosmetics\particle\types\RainbowParticle;
use reflex\cosmetics\particle\types\AngryVillagerParticle;
use reflex\cosmetics\particle\types\HappyVillagerParticle;
use reflex\cosmetics\particle\types\MeteorParticle;
use reflex\cosmetics\particle\types\SparkParticle;
use reflex\cosmetics\particle\types\LightningSparkParticle;

enum Particle: string {
    case HEART = 'heart';
    case RAINBOW = 'rainbow';
    case ANGRY_VILLAGER = 'angry_villager';
    case HAPPY_VILLAGER = 'happy_villager';
    case METEOR = 'meteor';
    case SPARK = 'spark';
    case LIGHTNING_SPARK = 'lightning_spark';
    
    public function getType(): ParticleType {
        return match ($this) {
            self::HEART => new HeartParticle(),
            self::RAINBOW => new RainbowParticle(),
            self::ANGRY_VILLAGER => new AngryVillagerParticle(),
            self::HAPPY_VILLAGER => new HappyVillagerParticle(),
            self::METEOR => new MeteorParticle(),
            self::SPARK => new SparkParticle(),
            self::LIGHTNING_SPARK => new LightningSparkParticle()
        };
    }
}