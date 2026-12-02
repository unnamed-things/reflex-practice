<?php

declare(strict_types=1);

namespace reflex\settings;

use pocketmine\network\mcpe\protocol\PlayerAuthInputPacket;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\ActorEventPacket;
use pocketmine\network\mcpe\protocol\types\inventory\UseItemOnEntityTransactionData;
use pocketmine\network\mcpe\protocol\types\PlayerAuthInputFlags;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use pocketmine\network\mcpe\NetworkSession;
use pocketmine\network\mcpe\protocol\types\ActorEvent;
use reflex\player\PracticePlayer;
use reflex\sound\VanillaSounds;
use reflex\Reflex;
use pocketmine\utils\TextFormat;

final class SettingsPacketHandler {

    public static function init(Reflex $plugin): void {
        $interceptor = $plugin->getPacketInterceptor();

        $interceptor->interceptIncoming(function(PlayerAuthInputPacket|InventoryTransactionPacket|LevelSoundEventPacket $packet, NetworkSession $session): bool {
            $player = $session->getPlayer();
            if (!$player instanceof PracticePlayer) return true;

            if ($packet instanceof PlayerAuthInputPacket) {
                if (SettingsManager::isEnabled($player, 'auto_sprint')) {
                    if (
                        !$player->isSprinting()
                        && $packet->getInputFlags()->get(PlayerAuthInputFlags::UP)
                        && !$packet->getInputFlags()->get(PlayerAuthInputFlags::SNEAKING)
                    ) {
                        $player->setSprinting();
                    }
                }

                if ($packet->getInputFlags()->get(PlayerAuthInputFlags::MISSED_SWING)) {
                    if ($player->getClicksData()->isClicksLimit()) return false;
                    $player->getClicksData()->addClick();
                    if (SettingsManager::isEnabled($player, 'cps')) {
                        $player->sendTip(TextFormat::AQUA . $player->getClicksData()->getClicks() . ' CPS');
                    }
                }
            }

            if (
                ($packet instanceof LevelSoundEventPacket && $packet->sound === LevelSoundEvent::ATTACK_NODAMAGE)
                || ($packet instanceof InventoryTransactionPacket && $packet->trData instanceof UseItemOnEntityTransactionData)
            ) {
                if ($player->getClicksData()->isClicksLimit()) return false;
                $player->getClicksData()->addClick();
                if (SettingsManager::isEnabled($player, 'cps')) {
                    $player->sendTip(TextFormat::AQUA . $player->getClicksData()->getClicks() . ' CPS');
                }
            }

            return true;
        });

        $interceptor->interceptOutgoing(function(ActorEventPacket $packet, NetworkSession $session): bool {
            $player = $session->getPlayer();
            if (!$player instanceof PracticePlayer) return true;

            if (SettingsManager::isEnabled($player, 'no_hurt_cam')) {
                if ($packet->eventId === ActorEvent::HURT_ANIMATION && $packet->actorRuntimeId === $player->getId()) {
                    VanillaSounds::GAME_PLAYER_HURT()->send($player);
                    return false;
                }
            }

            return true;
        });
    }
}