<?php

declare(strict_types=1);

namespace reflex\ffa\modes;

use reflex\player\PracticePlayer;
use reflex\data\KnockBackData;
use pocketmine\world\World;

interface FFAMode
{
    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function giveKit(PracticePlayer $player): void;

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function teleportToArena(PracticePlayer $player): void;

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function joinArena(PracticePlayer $player): void;

    /**
     * @param PracticePlayer $player
     * @return bool
     */
    public function isInArena(PracticePlayer $player): bool;

    /**
     * @param PracticePlayer $player
     * @return void
     */
    public function removeFromArena(PracticePlayer $player): void;

    /**
     * @param string $nickname
     * @return void
     */
    public function removeFromArenaByName(string $nickname): void;

    /**
     * @return World
     */
    public function getArena(): World;
    
    /**
     * @return KnockBackData
     */
    public function getKnockBackData(): KnockBackData;

    /**
     * @return int
     */
    public function getArenaY(): int;

    /**
     * @return array
     */
    public function getPlayers(): array;

    /**
     * @return int
     */
    public function getOnlinePlayers(): int;
}