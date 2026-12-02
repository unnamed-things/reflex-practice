<?php

declare(strict_types=1);

namespace reflex\ffa\modes\build\block;

use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\block\VanillaBlocks;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelEvent;
use reflex\player\PracticePlayer;
use pocketmine\world\particle\BlockBreakParticle;
use pocketmine\world\Position;
use pocketmine\world\World;
use reflex\ffa\modes\build\BuildMode;

final class BlockManager
{
    public const int REMOVE_RETURN_TIME = 8;
    public const float BREAKING_HARDNESS = 65535 / (10 * (self::REMOVE_RETURN_TIME + 3) + 70);

    /** @var array<string, array{Block, int}> */
    private array $placedBlocks = [];
    /** @var array<string, array{Block, int}> */
    private array $brokenBlocks = [];

    public function __construct(
        private readonly BuildMode $manager,
        private readonly World $world
    ) {
    }

    public function hasPlaced(Position $position): bool
    {
        return isset($this->placedBlocks[World::blockHash(
                $position->getX(),
                $position->getY(),
                $position->getZ()
            )]);
    }

    public function hasBroken(Position $position): bool
    {
        return isset($this->brokenBlocks[World::blockHash(
                $position->getX(),
                $position->getY(),
                $position->getZ()
            )]);
    }

    public function addPlaced(Block $block): void
    {
        $position = $block->getPosition();
        $this->placedBlocks[World::blockHash(
            $position->getX(),
            $position->getY(),
            $position->getZ()
        )] = [$block, time()];
        $this->world->broadcastPacketToViewers($position = $block->getPosition(), LevelEventPacket::create(
            LevelEvent::BLOCK_START_BREAK,
            (int)self::BREAKING_HARDNESS,
            $position
        ));
    }

    public function addBroken(Block $block): void
    {
        $position = $block->getPosition();
        $this->brokenBlocks[World::blockHash(
            $position->getX(),
            $position->getY(),
            $position->getZ()
        )] = [$block, time()];
    }

    public function removePlaced(Position $position, bool $replace = true): void
    {
        $this->world->broadcastPacketToViewers($position, LevelEventPacket::create(
            LevelEvent::BLOCK_STOP_BREAK,
            0,
            $position
        ));

        $hash = World::blockHash($position->getX(), $position->getY(), $position->getZ());
        if ($replace) {
            if (isset($this->placedBlocks[$hash])) {
                $this->world->addParticle($position, new BlockBreakParticle($this->placedBlocks[$hash][0]));
            }
            $this->world->setBlock($position, VanillaBlocks::AIR());
        }

        unset($this->placedBlocks[$hash]);
    }

    public function removeBroken(Position $position): void
    {
        $hash = World::blockHash($position->getX(), $position->getY(), $position->getZ());
        if (isset($this->brokenBlocks[$hash])) {
            $block = $this->brokenBlocks[$hash][0];
            if ($this->hasPlaced($position)) {
                $this->removePlaced($position, false);
            }
            $this->world->setBlock($position, $block);
            unset($this->brokenBlocks[$hash]);
        }
    }


    public function reset(): void
    {
        /** @var Block $block */
        foreach ($this->placedBlocks as [$block]) {
            $this->removePlaced($block->getPosition());
        }

        /** @var Block $block */
        foreach ($this->brokenBlocks as [$block]) {
            $this->removeBroken($block->getPosition());
        }
    }

    public function update(): void
    {
        /** @var Block $block */
        foreach ($this->placedBlocks as [$block, $time]) {
            if ((time() - $time) >= self::REMOVE_RETURN_TIME) {
                $this->removePlaced($block->getPosition());
            }
        }

        /** @var Block $block */
        foreach ($this->brokenBlocks as [$block, $time]) {
            if ((time() - $time) >= self::REMOVE_RETURN_TIME) {
                $this->removeBroken($block->getPosition());
            }
        }

        foreach ($this->manager->getPlayers() as $playerCache) {
            $player = $playerCache->getPlayer();
            if (!($player->isConnected()) || $this->manager->isInSpawn($player) || !($this->manager->isInArena($player))) {
                continue;
            }

            $inventory = $player->getInventory();
            $blocks = 0;
            foreach ($inventory->getContents() as $item) {
                if ($item->getTypeId() === -BlockTypeIds::SANDSTONE) {
                    $blocks += $item->getCount();
                }
            }

            if ($blocks < 64) {
                $inventory->addItem(VanillaBlocks::SANDSTONE()->asItem()->setCount((64 - $blocks)));
            }
        }
    }

    public static function sendForceFieldParticle(PracticePlayer $player, Vector3 $vector3): void
    {
        $player->getNetworkSession()->sendDataPacket(LevelEventPacket::create(
            LevelEvent::PARTICLE_BLOCK_FORCE_FIELD,
            0,
            $vector3->add(0.5, 0.5, 0.5)
        ));
    }
}