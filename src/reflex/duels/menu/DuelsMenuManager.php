<?php

declare(strict_types=1);

namespace reflex\duels\menu;

use jojoe77777\FormAPI\SimpleForm;
use jojoe77777\FormAPI\ModalForm;
use reflex\duels\invite\DuelInvite;
use reflex\duels\modes\DuelMode;
use reflex\duels\DuelsManager;
use reflex\player\PracticePlayer;
use reflex\util\Translator;
use reflex\Reflex;

final readonly class DuelsMenuManager
{
    private Reflex $plugin;

    public function __construct(private DuelsManager $duelsManager)
    {
        $this->plugin = $this->duelsManager->getPlugin();
    }

    public function sendQueueTypeMenu(PracticePlayer $player): void
    {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) {
            if ($data === null) return;
            match ($data) {
                0 => $this->sendQueueMenu($player, true),
                1 => $this->sendQueueMenu($player, false),
                2 => $this->sendInvitesMenu($player),
                default => null
            };
        });

        $form->setTitle(Translator::translate('duels.menu.queue_type.title', $player));

        $queue = $this->duelsManager->getQueue();

        $rankedWaiting = $queue->getWaiting(null, true);
        $unrankedWaiting = $queue->getWaiting(null, false);
        $rankedPlaying = $this->duelsManager->getPlayingCount(null, true);
        $unrankedPlaying = $this->duelsManager->getPlayingCount(null, false);

        $form->addButton(
            Translator::translate('duels.menu.queue_type.ranked', $player, [$rankedPlaying, $rankedWaiting]),
            0,
            "textures/items/diamond_sword"
        );
        $form->addButton(
            Translator::translate('duels.menu.queue_type.unranked', $player, [$unrankedPlaying, $unrankedWaiting]),
            0,
            "textures/items/gold_sword"
        );
        $form->addButton(
            Translator::translate('duels.menu.queue_type.invites', $player, [count($this->duelsManager->getInviteManager()->getInvitesFor($player))]),
            0,
            "textures/ui/color_plus"
        );

        $player->sendForm($form);
    }

    private function sendQueueMenu(PracticePlayer $player, bool $ranked): void
    {
        $queue = $this->duelsManager->getQueue();
        $modes = DuelMode::cases();

        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) use ($queue, $modes, $ranked) {
            if ($data === null) return;
            if (!$this->plugin->getLobbyManager()->isInLobby($player) ||
                $queue->hasPlayer($player) ||
                !isset($modes[$data])) {
                return;
            }
            $mode = $modes[$data];
            if ($this->duelsManager->getPool()->getRandomConfiguration($mode) === null) return;
            $queue->addPlayer($player, $mode, $ranked);
        });

        $form->setTitle(Translator::translate('duels.menu.queue.title', $player));

        foreach ($modes as $mode) {
            $form->addButton(
                Translator::translate(
                    'duels.menu.queue.button',
                    $player,
                    [
                        $mode->getDisplayName(),
                        $this->duelsManager->getPlayingCount($mode, $ranked),
                        $queue->getWaiting($mode, $ranked)
                    ]
                ),
                0,
                $mode->getFormIcon()
            );
        }

        $player->sendForm($form);
    }

    public function sendInviteTypeMenu(PracticePlayer $player, PracticePlayer $target): void
    {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) use ($target) {
            if ($data === null) return;
            $ranked = match($data) {
                0 => true,
                default => false
            };
            $this->sendInviteMenu($player, $target, $ranked);
        });

        $queue = $this->duelsManager->getQueue();

        $rankedWaiting = $queue->getWaiting(null, true);
        $unrankedWaiting = $queue->getWaiting(null, false);
        $rankedPlaying = $this->duelsManager->getPlayingCount(null, true);
        $unrankedPlaying = $this->duelsManager->getPlayingCount(null, false);

        $form->setTitle(Translator::translate('duels.menu.invite_type.title', $player, [$target->getName()]));
        $form->addButton(Translator::translate('duels.menu.invite_type.ranked', $player, [$rankedPlaying, $rankedWaiting]), 0, "textures/items/diamond_sword");
        $form->addButton(Translator::translate('duels.menu.invite_type.unranked', $player, [$unrankedPlaying, $unrankedWaiting]), 0, "textures/items/gold_sword");

        $player->sendForm($form);
    }

    private function sendInviteMenu(PracticePlayer $player, PracticePlayer $target, bool $ranked): void
    {
        $inviteManager = $this->duelsManager->getInviteManager();
        if ($inviteManager->getInviteFrom($player, $target) !== null) {
            $player->sendMessage(Translator::translate('duels.command.invite.already_sent', $player));
            return;
        }

        $queue = $this->duelsManager->getQueue();
        $modes = DuelMode::cases();

        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) use ($inviteManager, $target, $queue, $modes, $ranked) {
            if ($data === null) return;
            if (!$target->isConnected()) {
                $player->sendMessage(Translator::translate('player.not_found', $player));
                return;
            }
            if (!$this->plugin->getLobbyManager()->isInLobby($player) ||
                !$this->plugin->getLobbyManager()->isInLobby($target) ||
                $queue->hasPlayer($player) ||
                $queue->hasPlayer($target) ||
                !isset($modes[$data])) {
                return;
            }
            $mode = $modes[$data];
            if ($this->duelsManager->getPool()->getRandomConfiguration($mode) === null) return;
            $inviteManager->sendInvite($player, $target, $mode, $ranked);
        });

        $form->setTitle(Translator::translate('duels.menu.invite.title', $player, [$target->getName()]));

        foreach ($modes as $mode) {
            $form->addButton(
                Translator::translate(
                    'duels.menu.invite.button',
                    $player,
                    [$mode->getDisplayName(), $this->duelsManager->getPlayingCount($mode, $ranked), $queue->getWaiting($mode, $ranked)]
                ),
                0,
                $mode->getFormIcon()
            );
        }

        $player->sendForm($form);
    }

    public function sendInvitesMenu(PracticePlayer $player): void
    {
        $inviteManager = $this->duelsManager->getInviteManager();
        $invites = $inviteManager->getInvitesFor($player);

        $form = new SimpleForm(function (PracticePlayer $player, ?int $data) use ($invites, $inviteManager) {
            if ($data === null) return;
            if (!isset($invites[$data])) return;

            /** @var DuelInvite $invite */
            $invite = $invites[$data];
            $sender = $invite->getSender();
            $target = $player;

            if (!$sender->isConnected() || !$target->isConnected()) return;

            $senderName = $sender->getName();
            $modeName = $invite->getMode()->getDisplayName();
            $type = $invite->isRanked() ? "Ranked" : "Unranked";

            $confirmForm = new ModalForm(function (PracticePlayer $player, ?bool $result) use ($inviteManager, $invite, $sender, $target) {
                if ($result === null) return;

                $inviteManager->removeInviteFrom($sender, $target);
                if ($result) {
                    $sender->sendMessage(Translator::translate("duel.command.invite.accepted_by", $sender, [$target->getName()]));
                    $target->sendMessage(Translator::translate("duel.command.invite.accepted", $target, [$sender->getName()]));
                    $this->duelsManager->create($invite->getMode(), $invite->isRanked(), $target, $sender);
                } else {
                    $target->sendMessage(Translator::translate("duel.command.invite.declined", $target, [$sender->getName()]));
                    $sender->sendMessage(Translator::translate("duel.command.invite.declined_by", $sender, [$target->getName()]));
                }
            });

            $confirmForm->setTitle(Translator::translate('duels.menu.invite.confirm_title', $player));
            $confirmForm->setContent(Translator::translate('duels.menu.invite.confirm_content', $player, [$senderName, $modeName . " " . $type]));
            $confirmForm->setButton1(Translator::translate('duels.menu.invite.confirm_accept', $player));
            $confirmForm->setButton2(Translator::translate('duels.menu.invite.confirm_decline', $player));

            $player->sendForm($confirmForm);
        });

        $form->setTitle(Translator::translate('duels.menu.invites.title', $player));

        if (empty($invites)) {
            $form->setContent(Translator::translate('duels.menu.invites.empty', $player));
        } else {
            foreach ($invites as $invite) {
                $sender = $invite->getSender()->getName();
                $mode = $invite->getMode()->getDisplayName();
                $type = $invite->isRanked() ? "Ranked" : "Unranked";

                $form->addButton(
                    Translator::translate('duels.menu.invites.button', $player, [$sender, $mode . " " . $type]),
                    0,
                    "textures/ui/icon_steve"
                );
            }
        }

        $player->sendForm($form);
    }
}