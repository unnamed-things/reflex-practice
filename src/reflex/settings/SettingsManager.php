<?php

declare(strict_types=1);

namespace reflex\settings;

use reflex\Reflex;
use reflex\player\PracticePlayer;
use reflex\util\Translator;
use jojoe77777\FormAPI\SimpleForm;
use jojoe77777\FormAPI\CustomForm;

final class SettingsManager
{
    /** @var Setting[] */
    private static array $settings = [];

    public static function init(Reflex $plugin): void
    {
        self::register(new Setting("auto_sprint", SettingSection::GAMEPLAY()));
        self::register(new Setting("arena_respawn", SettingSection::GAMEPLAY()));
        self::register(new Setting("hide_non_opponents", SettingSection::GAMEPLAY()));
        self::register(new Setting("lock_sword_pearl", SettingSection::GAMEPLAY()));
        
        self::register(new Setting("scoreboard", SettingSection::VISUAL()));
        self::register(new Setting("cps", SettingSection::VISUAL()));
        self::register(new Setting("lightning_kill", SettingSection::VISUAL()));
        self::register(new Setting("display_others_particles", SettingSection::VISUAL()));
        self::register(new Setting("no_hurt_cam", SettingSection::VISUAL()));
        
        self::register(new Setting("direct_messages", SettingSection::PRIVACY()));
        
        SettingsPacketHandler::init($plugin);
        $plugin->getScheduler()->scheduleRepeatingTask(new ClicksResetTask(), 100);
    }

    public static function register(Setting $setting): void
    {
        self::$settings[$setting->getId()] = $setting;
    }

    public static function getSettingsBySection(SettingSection $section): array
    {
        $result = [];
        foreach (self::$settings as $setting) {
            if ($setting->getSection() === $section) {
                $result[] = $setting;
            }
        }
        return $result;
    }

    public static function sendSettingsForm(PracticePlayer $player): void
    {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) {
            if ($data === null) {
                Reflex::getInstance()->getLobbyManager()->sendMenuForm($player);
                return;
            }
            
            $sections = [SettingSection::GAMEPLAY(), SettingSection::VISUAL(), SettingSection::PRIVACY()];
            
            if ($data === count($sections)) {
        Reflex::getInstance()->getLobbyManager()->sendMenuForm($player);
        return;
    }

            if (isset($sections[$data])) {
                self::sendSectionSettingsForm($player, $sections[$data]);
            }
        });
        
        $form->setTitle(Translator::translate("settings.menu.title", $player));
        $form->setContent(Translator::translate("settings.menu.content", $player));
        
        foreach ([SettingSection::GAMEPLAY(), SettingSection::VISUAL(), SettingSection::PRIVACY()] as $section) {
            $form->addButton(
                $section->getDisplayName($player),
                0,
                $section->getIcon()
            );
        }
        
        $form->addButton(
            Translator::translate("menu.button.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        
        $player->sendForm($form);
    }

    public static function sendSectionSettingsForm(PracticePlayer $player, SettingSection $section): void {
    $provider = Reflex::getInstance()->getProvider();

    $form = new CustomForm(function (PracticePlayer $player, ?array $data) use ($section, $provider) {
        if ($data === null) {
            self::sendSettingsForm($player);
            return;
        }

        $settings = self::getSettingsBySection($section);
        $toggleIndex = 1;
        
        foreach ($settings as $setting) {
            $value = (bool)($data[$toggleIndex] ?? false);
            $oldValue = $provider->getValue($player, 'settings', $setting->getId(), false);
            $provider->setValue($player, 'settings', $setting->getId(), $value);

            if ($setting->getId() === "scoreboard") {
                if ($value && !$oldValue) {
                    Reflex::getInstance()->getLobbyManager()->updateScoreboard($player);
                } elseif (!$value && $oldValue) {
                    $player->getScoreboard()?->remove();
                    $player->setScoreboard(null);
                }
            }
            
            $toggleIndex += 2;
        }

        $player->sendTranslatedMessage("settings.updated");
    });

    $form->setTitle($section->getDisplayName($player));
    $form->addLabel(Translator::translate("settings.section.description", $player));

    $settings = self::getSettingsBySection($section);
    foreach ($settings as $setting) {
        $currentValue = $provider->getValue($player, 'settings', $setting->getId(), false);
        $form->addToggle(
            $setting->getName($player),
            $currentValue
        );
        $form->addLabel("§7" . $setting->getDescription($player));
    }

    $player->sendForm($form);
}

    public static function isEnabled(PracticePlayer $player, string $settingId): bool
    {
        $provider = Reflex::getInstance()->getProvider();
        return $provider->getValue($player, 'settings', $settingId, false);
    }
}