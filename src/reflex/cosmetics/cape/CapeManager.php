<?php

declare(strict_types=1);

namespace reflex\cosmetics\cape;

use reflex\cosmetics\CosmeticsManager;
use reflex\cosmetics\cape\listener\CapeListener;
use reflex\player\PracticePlayer;
use jojoe77777\FormAPI\SimpleForm;
use reflex\util\Translator;
use pocketmine\entity\Skin;
use pocketmine\player\Player;
use GdImage;

final class CapeManager {

    /** @var array<int, Cape> */
    private readonly array $capes;
    
    /** @var array<string, string> */
    private array $capesData = [];

    public function __construct(private readonly CosmeticsManager $cosmeticsManager) {
        $plugin = $this->cosmeticsManager->getPlugin();
        
        foreach (Cape::cases() as $cape) {
            $plugin->saveResource("capes/" . $cape->value . ".png");
            $this->capesData[$cape->value] = $this->createCape($cape->value);
        }
    
        $this->capes = Cape::cases();

        $plugin->getServer()->getPluginManager()->registerEvents(
            new CapeListener($this),
            $plugin
        );
    }

    public function createCape(string $cape): string
    {
        $path = $this->cosmeticsManager->getPlugin()->getDataFolder() . "capes/" . $cape . ".png";

        $bytes = "";
        $image = @imagecreatefrompng($path);

        if (!($image instanceof GdImage)) {
            return "";
        }

        for ($y = 0; $y < imagesy($image); $y++) {
            for ($x = 0; $x < imagesx($image); $x++) {
                $rgba = @imagecolorat($image, $x, $y);

                $a = ((~(($rgba >> 24))) << 1) & 0xff;
                $r = ($rgba >> 16) & 0xff;
                $g = ($rgba >> 8) & 0xff;
                $b = $rgba & 0xff;

                $bytes .= chr($r) . chr($g) . chr($b) . chr($a);
            }
        }
        @imagedestroy($image);

        if (strlen($bytes) !== 8192) {
            return "";
        }

        return $bytes;
    }

    public function setCape(PracticePlayer $player, Cape $cape): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player,
            'cosmetics',
            'cape',
            $cape->value
        );
        $this->updateSkin($player, $cape);
    }

    public function removeCape(PracticePlayer $player): void {
        $this->cosmeticsManager->getPlugin()->getProvider()->setValue(
            $player,
            'cosmetics',
            'cape',
            false
        );
        $this->updateSkin($player, null);
    }

    public function getCurrentCape(PracticePlayer $player): ?Cape {
        $capeValue = $this->cosmeticsManager->getPlugin()->getProvider()->getValue(
            $player,
            'cosmetics',
            'cape'
        );

        return $capeValue !== false ? Cape::from((string)$capeValue) : null;
    }

    public function updateSkin(Player $player, ?Cape $cape): void {
        $oldSkin = $player->getSkin();
        $capeData = $cape !== null ? $this->capesData[$cape->value] : '';

        $player->setSkin(new Skin(
            $oldSkin->getSkinId(),
            $oldSkin->getSkinData(),
            $capeData,
            $oldSkin->getGeometryName(),
            $oldSkin->getGeometryData()
        ));
        $player->sendSkin();
    }

    public function sendCapesMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            if ($data === null) {
                $this->cosmeticsManager->sendCosmeticsMenu($player);
                return;
            }

            switch ($data) {
                case 0:
                    $this->sendCapesSelectionMenu($player);
                    break;
                case 1:
                    $this->removeCape($player);
                    $player->sendMessage(Translator::translate("cosmetics.capes.removed", $player));
                    break;
                case 2:
                    $this->cosmeticsManager->sendCosmeticsMenu($player);
                    break;
            }
        });

        $form->setTitle(Translator::translate("cosmetics.capes.title", $player));
        $form->addButton(Translator::translate("cosmetics.capes.select", $player), 0, "textures/items/banner_pattern");
        $form->addButton(Translator::translate("cosmetics.capes.remove", $player), 0, "textures/ui/trash");
        $form->addButton(Translator::translate("cosmetics.capes.back", $player), 0, "textures/ui/arrow_left");

        $player->sendForm($form);
    }

    public function sendCapesSelectionMenu(PracticePlayer $player): void {
        $form = new SimpleForm(function (PracticePlayer $player, ?int $data = null): void {
            if ($data === null) return;

            if ($data === count($this->capes)) {
                $this->sendCapesMenu($player);
                return;
            }

            $cape = $this->capes[$data] ?? null;
            if ($cape !== null) {
                if (!$player->hasPermission($cape->getType()->getPermission())) {
                    $player->sendMessage(Translator::translate("cosmetics.capes.no_permission", $player));
                    return;
                }

                $currentCape = $this->getCurrentCape($player);
                if ($currentCape === $cape) {
                    $player->sendMessage(Translator::translate("cosmetics.capes.already_selected", $player));
                    return;
                }

                $this->setCape($player, $cape);
                $player->sendMessage(Translator::translate("cosmetics.capes.selected", $player, [
                    $cape->getType()->getDisplayName($player)
                ]));
            }
        });

        $form->setTitle(Translator::translate("cosmetics.capes.select_title", $player));

        foreach ($this->capes as $cape) {
            $hasPermission = $player->hasPermission($cape->getType()->getPermission());
            $isSelected = $this->getCurrentCape($player) === $cape;

            $buttonText = $isSelected
                ? Translator::translate("cosmetics.capes.selected_button", $player, [$cape->getType()->getDisplayName($player)])
                : Translator::translate("cosmetics.capes.button", $player, [$cape->getType()->getDisplayName($player)]);

            if (!$hasPermission) {
                $buttonText = Translator::translate("cosmetics.capes.locked_button", $player, [$cape->getType()->getDisplayName($player)]);
            }

            $form->addButton($buttonText, 0, $cape->getType()->getIcon());
        }

        $form->addButton(Translator::translate("cosmetics.capes.back", $player), 0, "textures/ui/arrow_left");
        $player->sendForm($form);
    }
}