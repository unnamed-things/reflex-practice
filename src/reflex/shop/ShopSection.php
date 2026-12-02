<?php

declare(strict_types=1);

namespace reflex\shop;

use reflex\player\PracticePlayer;
use reflex\util\Translator;

final class ShopSection {

    /** @var ShopItem[] */
    private array $items = [];

    public function __construct(
        private string $id,
        private string $iconPath,
        ShopItem ...$items
    ) {
        $this->items = $items;
    }

    public function getId(): string {
        return $this->id;
    }

    public function getIconPath(): string {
        return $this->iconPath;
    }

    public function getName(PracticePlayer $player): string {
        return Translator::translate("shop.section.{$this->id}", $player);
    }

    /** @return ShopItem[] */
    public function getItems(): array {
        return $this->items;
    }
}