<?php

namespace reflex\permission;

use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use pocketmine\permission\DefaultPermissionNames;

final class PermissionRegistry
{

    public static function register(string $permission, bool $default = false, string $description = ""): void
    {
        $manager = PermissionManager::getInstance();
        
        $perm = new Permission($permission, $description, []);
        $manager->addPermission($perm);

        $root = $default 
            ? $manager->getPermission(DefaultPermissionNames::GROUP_USER)
            : $manager->getPermission(DefaultPermissionNames::GROUP_OPERATOR);

        $root?->addChild($perm->getName(), true);
    }

    public static function registerAll(): void
    {
        foreach (PermissionType::cases() as $case) {
            self::register($case->value, $case->getDefault(), $case->getDescription());
        }
    }
}