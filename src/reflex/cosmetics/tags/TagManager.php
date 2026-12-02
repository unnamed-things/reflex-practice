<?php

declare(strict_types=1);

namespace reflex\cosmetics\tags;

use reflex\cosmetics\CosmeticsManager;
use reflex\cosmetics\tags\listener\TagListener;
use reflex\player\PracticePlayer;
use jojoe77777\FormAPI\SimpleForm;
use reflex\util\Translator;
use reflex\permission\PermissionRegistry;

final readonly class TagManager {
    /** @var array<int, Tag> */
    private array $tags;

    public function __construct(private CosmeticsManager $cosmeticsManager) {
        $this->tags = Tag::cases();
        
        foreach ($this->tags as $tag) {
            PermissionRegistry::register($tag->getPermission());
        }
        
        $plugin = $this->cosmeticsManager->getPlugin();
        $plugin->getServer()->getPluginManager()->registerEvents(
            new TagListener($this), 
            $plugin
        );
    }

    public function setTag(PracticePlayer $player, Tag $tag): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player, 
            'cosmetics', 
            'tag', 
            $tag->value
        );
    }

    public function removeTag(PracticePlayer $player): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player, 
            'cosmetics', 
            'tag', 
            false
        );
    }

    public function getCurrentTag(PracticePlayer $player): ?Tag {
        $tagValue = $this->cosmeticsManager->getPlugin()->getProvider()->getValue(
            $player, 
            'cosmetics', 
            'tag'
        );
        
        return $tagValue !== false ? Tag::from((string)$tagValue) : null;
    }

    public function getFormattedTag(PracticePlayer $player): string {
        $currentTag = $this->getCurrentTag($player);
        return $currentTag !== null ? $currentTag->getChatFormat() : '';
    }

    public function sendTagsMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            if ($data === null) {
            $this->cosmeticsManager->sendCosmeticsMenu($player);
            return;
            }
            
            switch ($data) {
                case 0:
                    $this->sendTagsSelectionMenu($player);
                    break;
                case 1:
                    $this->removeTag($player);
                    $player->sendMessage(Translator::translate("cosmetics.tags.removed", $player));
                    break;
                case 2:
                    $this->cosmeticsManager->sendCosmeticsMenu($player);
                    break;
            }
        });

        $form->setTitle(Translator::translate("cosmetics.tags.title", $player));
        $form->addButton(
            Translator::translate("cosmetics.tags.select", $player),
            0,
            "textures/items/banner_pattern"
        );
        $form->addButton(
            Translator::translate("cosmetics.tags.remove", $player),
            0,
            "textures/ui/trash"
        );
        $form->addButton(
            Translator::translate("cosmetics.tags.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        
        $player->sendForm($form);
    }

    public function sendTagsSelectionMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            
            if ($data === count($this->tags) or $data === null) {
                $this->sendTagsMenu($player);
                return;
            }

            $tag = $this->tags[$data] ?? null;
            if ($tag !== null) {
                if (!$player->hasPermission($tag->getPermission())) {
                    $player->sendMessage(Translator::translate("cosmetics.tags.no_permission", $player));
                    return;
                }

                $currentTag = $this->getCurrentTag($player);
                if ($currentTag === $tag) {
                    $player->sendMessage(Translator::translate("cosmetics.tags.already_selected", $player));
                    return;
                }

                $this->setTag($player, $tag);
                $player->sendMessage(Translator::translate("cosmetics.tags.selected", $player, [
                    $tag->getDisplayName()
                ]));
            }
        });

        $form->setTitle(Translator::translate("cosmetics.tags.select_title", $player));
        
        foreach ($this->tags as $tag) {
            $hasPermission = $player->hasPermission($tag->getPermission());
            $isSelected = $this->getCurrentTag($player) === $tag;
            
            $buttonText = $isSelected 
                ? Translator::translate("cosmetics.tags.selected_button", $player, [$tag->getDisplayName()])
                : Translator::translate("cosmetics.tags.button", $player, [$tag->getDisplayName()]);
            
            if (!$hasPermission) {
                $buttonText = Translator::translate("cosmetics.tags.locked_button", $player, [$tag->getDisplayName()]);
            }
            
            $form->addButton($buttonText);
        }
        
        $form->addButton(
            Translator::translate("cosmetics.tags.back", $player),
            0,
            "textures/ui/arrow_left"
        );
        $player->sendForm($form);
    }
}