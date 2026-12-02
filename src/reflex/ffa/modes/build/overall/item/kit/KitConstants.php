<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\overall\item\kit;

final class KitConstants
{
    public const string ARGUMENT_SAVE = "save";
    public const string ARGUMENT_DISCARD = "discard";
    public const string ARGUMENT_RESET = "reset";

    public const string GOLDEN_SWORD = "golden_sword";
    public const string SANDSTONE = "sandstone";
    public const string STICK = "stick";
    public const string ENDER_PEARL = "ender_pearl";
    public const string BOW = "bow";
    public const string IRON_PICKAXE = "iron_pickaxe";
    public const string COBWEB = "cobweb";
    public const string GOLDEN_APPLE = "golden_apple";
    public const string ARROW = "arrow";

    public const array DEFAULT = [
        self::GOLDEN_SWORD => 0,
        self::SANDSTONE => 1,
        self::STICK => 2,
        self::ENDER_PEARL => 3,
        self::BOW => 4,
        self::IRON_PICKAXE => 5,
        self::COBWEB => 6,
        self::GOLDEN_APPLE => 7,
        self::ARROW => 8
    ];
}