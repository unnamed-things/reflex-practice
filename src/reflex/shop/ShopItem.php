<?php

declare(strict_types=1);

namespace reflex\shop;

use Closure;
use reflex\player\PracticePlayer;
use reflex\util\Translator;

final readonly class ShopItem {

    /**
     * @param string $id
     * @param int $price
     * @param Closure $onBuy
     */
    public function __construct(
        private string  $id,
        private int     $price,
        private Closure $onBuy
    ) {}

    public function getName(PracticePlayer $player): string {
        return Translator::translate("shop.item.$this->id", $player);
    }

    public function getPrice(): int {
        return $this->price;
    }

    public function onBuy(PracticePlayer $player): void {
        ($this->onBuy)($player);
    }
}