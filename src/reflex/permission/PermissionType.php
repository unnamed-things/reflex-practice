<?php

namespace reflex\permission;

enum PermissionType: string
{
    case LOBBY = 'practice.command.lobby';
    case GAMEMODE = 'practice.command.gamemode';
    case DATA = 'practice.command.data';
    case SURRENDER = 'practice.command.surrender';
    case REKIT = 'practice.command.rekit';
    case TELL = 'practice.command.tell';
    case RULES = "practice.command.rules";
    case PING = "practice.command.ping";
    case DUEL = "practice.command.duel";
    
    case COSMETICS_PARTICLE_HEART = "cosmetics.particle.heart";
    case COSMETICS_PARTICLE_RAINBOW = "cosmetics.particle.rainbow";
    case COSMETICS_PARTICLE_ANGRY_VILLAGER = "cosmetics.particle.angry_villager";
    case COSMETICS_PARTICLE_HAPPY_VILLAGER = "cosmetics.particle.happy_villager";
    case COSMETICS_PARTICLE_METEOR = "cosmetics.particle.meteor";
    case COSMETICS_PARTICLE_SPARK = "cosmetics.particle.spark";
    case COSMETICS_PARTICLE_LIGHTNING_SPARK = "cosmetics.particle.lightning_spark";
    case COSMETICS_FLY = "cosmetics.fly";
    case COSMETICS_CAPE_ENDERMAN = "cosmetics.cape.enderman";
    
    case CLIENT_CONSOLE = "practice.command.clientconsole";

	public function getDefault(): bool
    {
        return match($this) {
            self::DATA,
            self::COSMETICS_PARTICLE_HEART,
            self::COSMETICS_PARTICLE_RAINBOW,
            self::COSMETICS_PARTICLE_ANGRY_VILLAGER,
            self::COSMETICS_PARTICLE_HAPPY_VILLAGER,
            self::COSMETICS_PARTICLE_METEOR,
            self::COSMETICS_PARTICLE_SPARK,
            self::COSMETICS_PARTICLE_LIGHTNING_SPARK,
            self::COSMETICS_FLY,
            self::COSMETICS_CAPE_ENDERMAN,
            self::CLIENT_CONSOLE,
            self::GAMEMODE => false,
            default => true,
        };
    }

    public function getDescription(): string
    {
        return 'Permission for Practice';
    }
}