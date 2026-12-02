<?php

declare(strict_types=1);

namespace reflex\cosmetics;

use reflex\Reflex;
use reflex\util\Translator;
use reflex\cosmetics\particle\ParticleManager;
use reflex\cosmetics\tags\TagManager;
use reflex\cosmetics\fly\FlyManager;
use reflex\cosmetics\cape\CapeManager;
use jojoe77777\FormAPI\SimpleForm;
use pocketmine\player\Player;

final readonly class CosmeticsManager
{
	private ParticleManager $particleManager;
	private TagManager $tagManager;
	private FlyManager $flyManager;
	private CapeManager $capeManager;

	public function __construct(private Reflex $plugin)
	{
		$this->particleManager = new ParticleManager($this);
		$this->tagManager = new TagManager($this);
		$this->flyManager = new FlyManager($this);
		$this->capeManager = new CapeManager($this);
	}

	public function getPlugin() : Reflex
	{
		return $this->plugin;
	}

	public function getParticleManager() : ParticleManager
	{
		return $this->particleManager;
	}
	
	public function getTagManager() : TagManager
	{
		return $this->tagManager;
	}
	
	public function getFlyManager() : FlyManager
	{
		return $this->flyManager;
	}
	
	public function getCapeManager() : CapeManager
	{
		return $this->capeManager;
	}

	public function sendCosmeticsMenu(Player $player) : void
	{

		$form = new SimpleForm(function (Player $player, ?int $data = null) : void {
			match ($data) {
				0 => $this->particleManager->sendParticlesMenu($player),
				1 => $this->tagManager->sendTagsMenu($player),
				2 => $this->flyManager->sendFlyMenu($player),
				3 => $this->capeManager->sendCapesMenu($player),
				default => $this->plugin->getLobbyManager()->sendMenuForm($player)
			};
		});

		$form->setTitle(Translator::translate('cosmetics.menu.title', $player));
		$form->addButton(Translator::translate('cosmetics.menu.button_particles', $player), 0, "textures/ui/water_breathing_effect");
		$form->addButton(Translator::translate('cosmetics.menu.button_tags', $player), 0, "textures/items/name_tag");
		$form->addButton(Translator::translate('cosmetics.menu.button_fly', $player), 0, "textures/items/feather");
		$form->addButton(Translator::translate('cosmetics.menu.button_capes', $player), 0, "textures/ui/dressing_room_capes");

		$form->addButton(Translator::translate('menu.button.back', $player), 0, "textures/ui/arrow_left");
		$player->sendForm($form);
	}
}