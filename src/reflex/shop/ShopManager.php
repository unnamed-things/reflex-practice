<?php

declare(strict_types=1);

namespace reflex\shop;

use reflex\player\PracticePlayer;
use reflex\util\Translator;
use reflex\sound\VanillaSounds;
use jojoe77777\FormAPI\SimpleForm;
use jojoe77777\FormAPI\ModalForm;

final class ShopManager {

    /** @var ShopSection[] */
    private static array $sections = [];

    public static function init(): void {
        self::registerSection(
            new ShopSection("cosmetics", "textures/ui/mashup_hangar",
                new ShopItem("pizda", 100, function(PracticePlayer $player) {
                    $player->sendTranslatedMessage("shop.item.bought", [Translator::translate("shop.item.pizda", $player)]);
                }),
                new ShopItem("mama_foksa", 1, function(PracticePlayer $player) {
                    $player->sendTranslatedMessage("shop.item.bought", [Translator::translate("shop.item.mama_foksa", $player)]);
                })
            )
        );

        self::registerSection(
            new ShopSection("boosts", "textures/ui/poison_effect",
                new ShopItem("double_coins_1h", 500, function(PracticePlayer $player) {
                    $player->sendTranslatedMessage("shop.item.bought", [Translator::translate("shop.item.double_coins_1h", $player)]);
                })
            )
        );
    }

    public static function registerSection(ShopSection $section): void {
        self::$sections[$section->getId()] = $section;
    }

    public static function sendMainMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function(PracticePlayer $player, ?int $data) {
            if ($data === null) return;

            $sections = array_values(self::$sections);
            if (!isset($sections[$data])) return;

            self::sendSectionMenu($player, $sections[$data]);
        });

        $form->setTitle(Translator::translate("shop.menu.title", $player));
        $form->setContent(Translator::translate("shop.menu.content", $player));

        foreach (self::$sections as $section) {
            $form->addButton($section->getName($player), 0, $section->getIconPath());
        }

        $player->sendForm($form);
    }

    public static function sendSectionMenu(PracticePlayer $player, ShopSection $section): void {
        $form = new SimpleForm(function(PracticePlayer $player, ?int $data) use ($section) {
            if ($data === null) {
                self::sendMainMenu($player);
                return;
            }

            $items = $section->getItems();
            if (!isset($items[$data])) return;

            $item = $items[$data];
            self::sendConfirmationForm($player, $item);
        });

        $form->setTitle($section->getName($player));
        $form->setContent(Translator::translate("shop.section.content", $player));

        foreach ($section->getItems() as $item) {
            $form->addButton(Translator::translate("shop.item.button", $player, [
            $item->getName($player),
            $item->getPrice()
            ]));
        }

        $player->sendForm($form);
    }

    private static function sendConfirmationForm(PracticePlayer $player, ShopItem $item): void {
        $form = new ModalForm(function(PracticePlayer $player, ?bool $data) use ($item) {
            if ($data === null) {
                return;
            }

            if ($data) {
                self::buyItem($player, $item);
            }
        });

        $form->setTitle(Translator::translate("shop.confirm.title", $player));
        $form->setContent(Translator::translate("shop.confirm.content", $player, [
            $item->getName($player),
            $item->getPrice()
        ]));
        $form->setButton1(Translator::translate("shop.confirm.yes", $player));
        $form->setButton2(Translator::translate("shop.confirm.no", $player));

        $player->sendForm($form);
    }

    private static function buyItem(PracticePlayer $player, ShopItem $item): void {
        if ($player->getCoins() < $item->getPrice()) {
            $player->sendTranslatedMessage("shop.not_enough_coins");
            VanillaSounds::MOB_VILLAGER_NO()->send($player);
            return;
        }

        if ($player->removeCoins($item->getPrice())) {
            $item->onBuy($player);
            VanillaSounds::RANDOM_LEVELUP()->send($player);
        }
    }
}