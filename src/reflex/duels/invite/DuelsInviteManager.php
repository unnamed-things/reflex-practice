<?php

declare(strict_types=1);

namespace reflex\duels\invite;

use reflex\duels\modes\DuelMode;
use reflex\player\PracticePlayer;

final class DuelsInviteManager
{
    public const int EXPIRY_TIME = 60;

    /** @var array<string, DuelInvite[]> */
    private array $invites = [];

    public function sendInvite(PracticePlayer $sender, PracticePlayer $target, DuelMode $mode, bool $ranked): void
    {
        $this->invites[$target->getName()][] = new DuelInvite($sender, $mode, $ranked);
        $type = $ranked ? "Ranked" : "Unranked";
        $sender->sendTranslatedMessage("duel.command.invite.success", [$target->getName(), $mode->getDisplayName() . " " . $type]);
        $target->sendTranslatedMessage("duel.command.invite.notification", [$sender->getName(), $mode->getDisplayName() . " " . $type]);
    }

    public function getInviteFrom(PracticePlayer $sender, PracticePlayer $target): ?DuelInvite
    {
        if (isset($this->invites[$name = $target->getName()])) {
            foreach ($this->invites[$name] as $index => $invite) {
                if ($sender === $invite->getSender()) {
                    if ($invite->isExpired()) {
                        unset($this->invites[$name][$index]);
                        return null;
                    }
                    return $invite;
                }
            }
        }
        return null;
    }

    public function getLastInvite(PracticePlayer $target): ?DuelInvite
    {
        if (isset($this->invites[$name = $target->getName()])) {
            /** @var DuelInvite $invite */
            foreach (array_reverse($this->invites[$target->getName()]) as $index => $invite) {
                if ($invite->isExpired()) {
                    unset($this->invites[$name][$index]);
                    return null;
                }
                return $invite;
            }
        }
        return null;
    }
    
    public function getInvitesFor(PracticePlayer $target): array
{
    if (!isset($this->invites[$target->getName()])) {
        return [];
    }
    foreach ($this->invites[$target->getName()] as $index => $invite) {
        if ($invite->isExpired()) {
            unset($this->invites[$target->getName()][$index]);
        }
    }
    return array_values($this->invites[$target->getName()]);
}

    public function removeInviteFrom(PracticePlayer $sender, PracticePlayer $target): void
    {
        if (isset($this->invites[$name = $target->getName()])) {
            foreach ($this->invites[$name] as $index => $invite) {
                if ($sender === $invite->getSender()) {
                    unset($this->invites[$name][$index]);
                }
            }
        }
    }

    public function removeAllInvitesFrom(PracticePlayer $sender): void
    {
        foreach ($this->invites as $name => $invites) {
            foreach ($invites as $index => $invite) {
                if ($sender === $invite->getSender()) {
                    unset($this->invites[$name][$index]);
                }
            }
        }
    }

    public function removeAllInvitesTo(PracticePlayer $target): void
    {
        unset($this->invites[$target->getName()]);
    }
}