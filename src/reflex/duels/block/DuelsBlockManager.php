<?php

declare(strict_types=1);

namespace reflex\duels\block;

use reflex\duels\modes\Duel;
use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\world\BlockTransaction;
use pocketmine\world\World;

class DuelsBlockManager
{
    /** @var array<int, array{int, int, int}> */
    private array $placedBlocks = [];

    public function __construct(private readonly Duel $duel)
    {
    }

    public function addPlacedBlock(BlockTransaction $blockTransaction): void
    {
        foreach ($blockTransaction->getBlocks() as [$x, $y, $z]) {
            $this->placedBlocks[World::blockHash($x, $y, $z)] = [$x, $y, $z];
        }
    }

    public function isBlockPlaced(Block $block): bool
    {
        $position = $block->getPosition();
        return isset($this->placedBlocks[World::blockHash($position->x, $position->y, $position->z)]);
    }

    public function removePlacedBlock(Block $block): void
    {
        $position = $block->getPosition();
        unset($this->placedBlocks[World::blockHash($position->x, $position->y, $position->z)]);
    }

    public function clear(): void
    {
        $world = $this->duel->getWorldManager()->getWorld();
        $air = VanillaBlocks::AIR();
        foreach ($this->placedBlocks as [$x, $y, $z]) {
            $world->setBlockAt($x, $y, $z, $air);
        }
        $this->placedBlocks = [];
    }
}