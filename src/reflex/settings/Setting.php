<?php

declare(strict_types=1);

namespace reflex\settings;

use reflex\player\PracticePlayer;
use reflex\util\Translator;

readonly class Setting
{
    public function __construct(
        private string         $id,
        private SettingSection $section
    ) {}

    public function getSection(): SettingSection
    {
        return $this->section;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(PracticePlayer $player): string
    {
        return Translator::translate("settings.$this->id", $player);
    }

    public function getDescription(PracticePlayer $player): string
    {
        return Translator::translate("settings.$this->id.description", $player);
    }
}