<?php

declare(strict_types=1);

namespace reflex\duels\invite;

use reflex\duels\modes\DuelMode;
use pocketmine\player\Player;

readonly class DuelInvite
{
    private int $expiry;

    public function __construct(
        private Player $sender,
        private DuelMode $mode,
        private bool $ranked
    ) {
        $this->expiry = time() + DuelsInviteManager::EXPIRY_TIME;
    }

    public function getSender(): Player
    {
        return $this->sender;
    }

    public function getMode(): DuelMode
    {
        return $this->mode;
    }

    public function isRanked(): bool
    {
        return $this->ranked;
    }

    public function isExpired(): bool
    {
        return time() >= $this->expiry;
    }
}