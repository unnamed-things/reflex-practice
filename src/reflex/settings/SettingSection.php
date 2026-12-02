<?php

declare(strict_types=1);

namespace reflex\settings;

use pocketmine\utils\EnumTrait;
use reflex\player\PracticePlayer;
use reflex\util\Translator;

/**
 * @method static GAMEPLAY()
 * @method static VISUAL()
 * @method static PRIVACY()
 */
final class SettingSection
{
    use EnumTrait {
        __construct as Enum___construct;
    }

    protected static function setup(): void
    {
        self::registerAll(
            new self("gameplay"),
            new self("visual"),
            new self("privacy")
        );
    }

    public function getIcon(): string
    {
        return match($this->name()) {
            'gameplay' => 'textures/ui/controller_glyph_color',
            'visual' => 'textures/ui/camera-yo',
            'privacy' => 'textures/ui/lock_color',
            default => 'textures/ui/icon_none'
        };
    }

    public function getDisplayName(PracticePlayer $player): string
    {
        return Translator::translate("settings.section.{$this->name()}", $player);
    }
}