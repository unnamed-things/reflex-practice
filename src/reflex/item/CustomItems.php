<?php

declare(strict_types=1);

namespace reflex\item;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;
use pocketmine\utils\CloningRegistryTrait;
use reflex\Reflex;
use reflex\item\types\FFA;
use reflex\item\types\Duels;
use reflex\item\types\LeaveQueue;
use reflex\item\types\Menu;
use reflex\item\types\Spyglass;
use reflex\item\types\Shop;
use reflex\item\types\EnderPearl;
use reflex\item\types\SplashPotion;
use reflex\item\types\Fireball;

/**
 * @method static FFA FFA()
 * @method static Duels DUELS()
 * @method static LeaveQueue LEAVE_QUEUE()
 * @method static Menu MENU()
 * @method static Spyglass SPYGLASS()
 * @method static Shop SHOP()
 * @method static EnderPearl ENDER_PEARL()
 * @method static SplashPotion SPLASH_POTION()
 * @method static Fireball FIREBALL()
 */
final class CustomItems
{
	use CloningRegistryTrait;

	private function __construct()
	{
	}

	protected static function setup() : void
	{
		self::register('ffa', new FFA());
		self::register('duels', new Duels());
		self::register('leave_queue', new LeaveQueue(Reflex::getInstance()->getDuelsManager()));
		self::register('menu', new Menu());
		self::register('spyglass', new Spyglass());
		self::register('shop', new Shop());
		self::register('ender_pearl', new EnderPearl(Reflex::getInstance()->getCooldownManager(), new ItemIdentifier(ItemTypeIds::ENDER_PEARL), 'Ender Pearl'));
		self::register('splash_potion', new SplashPotion(new ItemIdentifier(ItemTypeIds::SPLASH_POTION), 'Splash Potion'));
		self::register('fireball', new Fireball());
	}

	/**
	 * @return array<string, Item>
	 */
	public static function getAll() : array
	{
		return self::_registryGetAll();
	}

	protected static function register(string $name, Item $item) : void
	{
		self::_registryRegister($name, $item);
	}
}