<?php

declare(strict_types=1);

namespace reflex\sound;

use pocketmine\utils\RegistryTrait;
use function assert;

/**
 * This doc-block is generated automatically, do not modify it manually.
 * This must be regenerated whenever registry members are added, removed or changed.
 * @see RegistryTrait::_generateMethodAnnotations()
 *
 * @method static VanillaSound AMBIENT_WEATHER_LIGHTNING_IMPACT()
 * @method static VanillaSound AMBIENT_WEATHER_RAIN()
 * @method static VanillaSound AMBIENT_WEATHER_THUNDER()
 * @method static VanillaSound BLOCK_CHORUSFLOWER_DEATH()
 * @method static VanillaSound BLOCK_CHORUSFLOWER_GROW()
 * @method static VanillaSound BLOCK_FALSE_PERMISSIONS()
 * @method static VanillaSound BLOCK_ITEMFRAME_ADD_ITEM()
 * @method static VanillaSound BLOCK_ITEMFRAME_BREAK()
 * @method static VanillaSound BLOCK_ITEMFRAME_PLACE()
 * @method static VanillaSound BLOCK_ITEMFRAME_REMOVE_ITEM()
 * @method static VanillaSound BLOCK_ITEMFRAME_ROTATE_ITEM()
 * @method static VanillaSound BUCKET_EMPTY_LAVA()
 * @method static VanillaSound BUCKET_EMPTY_WATER()
 * @method static VanillaSound BUCKET_FILL_LAVA()
 * @method static VanillaSound BUCKET_FILL_WATER()
 * @method static VanillaSound CAMERA_TAKE_PICTURE()
 * @method static VanillaSound CAULDRON_ADDDYE()
 * @method static VanillaSound CAULDRON_CLEANARMOR()
 * @method static VanillaSound CAULDRON_DYEARMOR()
 * @method static VanillaSound CAULDRON_EXPLODE()
 * @method static VanillaSound CAULDRON_FILLPOTION()
 * @method static VanillaSound CAULDRON_FILLWATER()
 * @method static VanillaSound CAULDRON_TAKEPOTION()
 * @method static VanillaSound CAULDRON_TAKEWATER()
 * @method static VanillaSound DAMAGE_FALLBIG()
 * @method static VanillaSound DAMAGE_FALLSMALL()
 * @method static VanillaSound DIG_CLOTH()
 * @method static VanillaSound DIG_GRASS()
 * @method static VanillaSound DIG_GRAVEL()
 * @method static VanillaSound DIG_SAND()
 * @method static VanillaSound DIG_SNOW()
 * @method static VanillaSound DIG_STONE()
 * @method static VanillaSound DIG_WOOD()
 * @method static VanillaSound ELYTRA_LOOP()
 * @method static VanillaSound FIRE_FIRE()
 * @method static VanillaSound FIRE_IGNITE()
 * @method static VanillaSound GAME_PLAYER_ATTACK_NODAMAGE()
 * @method static VanillaSound GAME_PLAYER_DIE()
 * @method static VanillaSound GAME_PLAYER_HURT()
 * @method static VanillaSound JUMP_CLOTH()
 * @method static VanillaSound JUMP_GRASS()
 * @method static VanillaSound JUMP_GRAVEL()
 * @method static VanillaSound JUMP_SAND()
 * @method static VanillaSound JUMP_SLIME()
 * @method static VanillaSound JUMP_SNOW()
 * @method static VanillaSound JUMP_STONE()
 * @method static VanillaSound JUMP_WOOD()
 * @method static VanillaSound LIQUID_LAVA()
 * @method static VanillaSound LIQUID_LAVAPOP()
 * @method static VanillaSound LIQUID_WATER()
 * @method static VanillaSound MINECART_BASE()
 * @method static VanillaSound MINECART_INSIDE()
 * @method static VanillaSound MOB_BAT_DEATH()
 * @method static VanillaSound MOB_BAT_HURT()
 * @method static VanillaSound MOB_BAT_IDLE()
 * @method static VanillaSound MOB_BAT_TAKEOFF()
 * @method static VanillaSound MOB_BLAZE_BREATHE()
 * @method static VanillaSound MOB_BLAZE_DEATH()
 * @method static VanillaSound MOB_BLAZE_HIT()
 * @method static VanillaSound MOB_BLAZE_SHOOT()
 * @method static VanillaSound MOB_CAT_HISS()
 * @method static VanillaSound MOB_CAT_HIT()
 * @method static VanillaSound MOB_CAT_MEOW()
 * @method static VanillaSound MOB_CAT_PURR()
 * @method static VanillaSound MOB_CAT_PURREOW()
 * @method static VanillaSound MOB_CHICKEN_HURT()
 * @method static VanillaSound MOB_CHICKEN_PLOP()
 * @method static VanillaSound MOB_CHICKEN_SAY()
 * @method static VanillaSound MOB_CHICKEN_STEP()
 * @method static VanillaSound MOB_COW_HURT()
 * @method static VanillaSound MOB_COW_MILK()
 * @method static VanillaSound MOB_COW_SAY()
 * @method static VanillaSound MOB_COW_STEP()
 * @method static VanillaSound MOB_CREEPER_DEATH()
 * @method static VanillaSound MOB_CREEPER_SAY()
 * @method static VanillaSound MOB_ELDERGUARDIAN_CURSE()
 * @method static VanillaSound MOB_ELDERGUARDIAN_DEATH()
 * @method static VanillaSound MOB_ELDERGUARDIAN_HIT()
 * @method static VanillaSound MOB_ELDERGUARDIAN_IDLE()
 * @method static VanillaSound MOB_ENDERDRAGON_DEATH()
 * @method static VanillaSound MOB_ENDERDRAGON_FLAP()
 * @method static VanillaSound MOB_ENDERDRAGON_GROWL()
 * @method static VanillaSound MOB_ENDERDRAGON_HIT()
 * @method static VanillaSound MOB_ENDERMEN_DEATH()
 * @method static VanillaSound MOB_ENDERMEN_HIT()
 * @method static VanillaSound MOB_ENDERMEN_IDLE()
 * @method static VanillaSound MOB_ENDERMEN_PORTAL()
 * @method static VanillaSound MOB_ENDERMEN_SCREAM()
 * @method static VanillaSound MOB_ENDERMEN_STARE()
 * @method static VanillaSound MOB_ENDERMITE_HIT()
 * @method static VanillaSound MOB_ENDERMITE_KILL()
 * @method static VanillaSound MOB_ENDERMITE_SAY()
 * @method static VanillaSound MOB_ENDERMITE_STEP()
 * @method static VanillaSound MOB_EVOCATION_FANGS_ATTACK()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_AMBIENT()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_CAST_SPELL()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_DEATH()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_HURT()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_PREPARE_ATTACK()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_PREPARE_SUMMON()
 * @method static VanillaSound MOB_EVOCATION_ILLAGER_PREPARE_WOLOLO()
 * @method static VanillaSound MOB_GHAST_AFFECTIONATE_SCREAM()
 * @method static VanillaSound MOB_GHAST_CHARGE()
 * @method static VanillaSound MOB_GHAST_DEATH()
 * @method static VanillaSound MOB_GHAST_FIREBALL()
 * @method static VanillaSound MOB_GHAST_MOAN()
 * @method static VanillaSound MOB_GHAST_SCREAM()
 * @method static VanillaSound MOB_GUARDIAN_AMBIENT()
 * @method static VanillaSound MOB_GUARDIAN_ATTACK_LOOP()
 * @method static VanillaSound MOB_GUARDIAN_DEATH()
 * @method static VanillaSound MOB_GUARDIAN_FLOP()
 * @method static VanillaSound MOB_GUARDIAN_HIT()
 * @method static VanillaSound MOB_GUARDIAN_LAND_DEATH()
 * @method static VanillaSound MOB_GUARDIAN_LAND_HIT()
 * @method static VanillaSound MOB_GUARDIAN_LAND_IDLE()
 * @method static VanillaSound MOB_HORSE_ANGRY()
 * @method static VanillaSound MOB_HORSE_ARMOR()
 * @method static VanillaSound MOB_HORSE_BREATHE()
 * @method static VanillaSound MOB_HORSE_DEATH()
 * @method static VanillaSound MOB_HORSE_DONKEY_ANGRY()
 * @method static VanillaSound MOB_HORSE_DONKEY_DEATH()
 * @method static VanillaSound MOB_HORSE_DONKEY_HIT()
 * @method static VanillaSound MOB_HORSE_DONKEY_IDLE()
 * @method static VanillaSound MOB_HORSE_EAT()
 * @method static VanillaSound MOB_HORSE_GALLOP()
 * @method static VanillaSound MOB_HORSE_HIT()
 * @method static VanillaSound MOB_HORSE_IDLE()
 * @method static VanillaSound MOB_HORSE_JUMP()
 * @method static VanillaSound MOB_HORSE_LAND()
 * @method static VanillaSound MOB_HORSE_LEATHER()
 * @method static VanillaSound MOB_HORSE_SKELETON_DEATH()
 * @method static VanillaSound MOB_HORSE_SKELETON_HIT()
 * @method static VanillaSound MOB_HORSE_SKELETON_IDLE()
 * @method static VanillaSound MOB_HORSE_SOFT()
 * @method static VanillaSound MOB_HORSE_WOOD()
 * @method static VanillaSound MOB_HORSE_ZOMBIE_DEATH()
 * @method static VanillaSound MOB_HORSE_ZOMBIE_HIT()
 * @method static VanillaSound MOB_HORSE_ZOMBIE_IDLE()
 * @method static VanillaSound MOB_HUSK_AMBIENT()
 * @method static VanillaSound MOB_HUSK_DEATH()
 * @method static VanillaSound MOB_HUSK_HURT()
 * @method static VanillaSound MOB_HUSK_STEP()
 * @method static VanillaSound MOB_IRONGOLEM_DEATH()
 * @method static VanillaSound MOB_IRONGOLEM_HIT()
 * @method static VanillaSound MOB_IRONGOLEM_THROW()
 * @method static VanillaSound MOB_IRONGOLEM_WALK()
 * @method static VanillaSound MOB_LLAMA_ANGRY()
 * @method static VanillaSound MOB_LLAMA_DEATH()
 * @method static VanillaSound MOB_LLAMA_EAT()
 * @method static VanillaSound MOB_LLAMA_HURT()
 * @method static VanillaSound MOB_LLAMA_IDLE()
 * @method static VanillaSound MOB_LLAMA_SPIT()
 * @method static VanillaSound MOB_LLAMA_STEP()
 * @method static VanillaSound MOB_LLAMA_SWAG()
 * @method static VanillaSound MOB_MAGMACUBE_BIG()
 * @method static VanillaSound MOB_MAGMACUBE_JUMP()
 * @method static VanillaSound MOB_MAGMACUBE_SMALL()
 * @method static VanillaSound MOB_PIG_BOOST()
 * @method static VanillaSound MOB_PIG_DEATH()
 * @method static VanillaSound MOB_PIG_SAY()
 * @method static VanillaSound MOB_PIG_STEP()
 * @method static VanillaSound MOB_POLARBEAR_DEATH()
 * @method static VanillaSound MOB_POLARBEAR_HURT()
 * @method static VanillaSound MOB_POLARBEAR_IDLE()
 * @method static VanillaSound MOB_POLARBEAR_STEP()
 * @method static VanillaSound MOB_POLARBEAR_WARNING()
 * @method static VanillaSound MOB_POLARBEAR_BABY_IDLE()
 * @method static VanillaSound MOB_RABBIT_DEATH()
 * @method static VanillaSound MOB_RABBIT_HOP()
 * @method static VanillaSound MOB_RABBIT_HURT()
 * @method static VanillaSound MOB_RABBIT_IDLE()
 * @method static VanillaSound MOB_SHEEP_SAY()
 * @method static VanillaSound MOB_SHEEP_SHEAR()
 * @method static VanillaSound MOB_SHEEP_STEP()
 * @method static VanillaSound MOB_SHULKER_AMBIENT()
 * @method static VanillaSound MOB_SHULKER_BULLET_HIT()
 * @method static VanillaSound MOB_SHULKER_CLOSE()
 * @method static VanillaSound MOB_SHULKER_CLOSE_HURT()
 * @method static VanillaSound MOB_SHULKER_DEATH()
 * @method static VanillaSound MOB_SHULKER_HURT()
 * @method static VanillaSound MOB_SHULKER_OPEN()
 * @method static VanillaSound MOB_SHULKER_SHOOT()
 * @method static VanillaSound MOB_SHULKER_TELEPORT()
 * @method static VanillaSound MOB_SILVERFISH_HIT()
 * @method static VanillaSound MOB_SILVERFISH_KILL()
 * @method static VanillaSound MOB_SILVERFISH_SAY()
 * @method static VanillaSound MOB_SILVERFISH_STEP()
 * @method static VanillaSound MOB_SKELETON_DEATH()
 * @method static VanillaSound MOB_SKELETON_HURT()
 * @method static VanillaSound MOB_SKELETON_SAY()
 * @method static VanillaSound MOB_SKELETON_STEP()
 * @method static VanillaSound MOB_SLIME_ATTACK()
 * @method static VanillaSound MOB_SLIME_BIG()
 * @method static VanillaSound MOB_SLIME_DEATH()
 * @method static VanillaSound MOB_SLIME_HURT()
 * @method static VanillaSound MOB_SLIME_JUMP()
 * @method static VanillaSound MOB_SLIME_SMALL()
 * @method static VanillaSound MOB_SLIME_SQUISH()
 * @method static VanillaSound MOB_SNOWGOLEM_DEATH()
 * @method static VanillaSound MOB_SNOWGOLEM_HURT()
 * @method static VanillaSound MOB_SNOWGOLEM_SHOOT()
 * @method static VanillaSound MOB_SPIDER_DEATH()
 * @method static VanillaSound MOB_SPIDER_SAY()
 * @method static VanillaSound MOB_SPIDER_STEP()
 * @method static VanillaSound MOB_SQUID_AMBIENT()
 * @method static VanillaSound MOB_SQUID_DEATH()
 * @method static VanillaSound MOB_SQUID_HURT()
 * @method static VanillaSound MOB_STRAY_AMBIENT()
 * @method static VanillaSound MOB_STRAY_DEATH()
 * @method static VanillaSound MOB_STRAY_HURT()
 * @method static VanillaSound MOB_STRAY_STEP()
 * @method static VanillaSound MOB_VEX_AMBIENT()
 * @method static VanillaSound MOB_VEX_CHARGE()
 * @method static VanillaSound MOB_VEX_DEATH()
 * @method static VanillaSound MOB_VEX_HURT()
 * @method static VanillaSound MOB_VILLAGER_DEATH()
 * @method static VanillaSound MOB_VILLAGER_HAGGLE()
 * @method static VanillaSound MOB_VILLAGER_HIT()
 * @method static VanillaSound MOB_VILLAGER_IDLE()
 * @method static VanillaSound MOB_VILLAGER_NO()
 * @method static VanillaSound MOB_VILLAGER_YES()
 * @method static VanillaSound MOB_VINDICATOR_DEATH()
 * @method static VanillaSound MOB_VINDICATOR_HURT()
 * @method static VanillaSound MOB_VINDICATOR_IDLE()
 * @method static VanillaSound MOB_WITCH_AMBIENT()
 * @method static VanillaSound MOB_WITCH_DEATH()
 * @method static VanillaSound MOB_WITCH_DRINK()
 * @method static VanillaSound MOB_WITCH_HURT()
 * @method static VanillaSound MOB_WITCH_THROW()
 * @method static VanillaSound MOB_WITHER_AMBIENT()
 * @method static VanillaSound MOB_WITHER_BREAK_BLOCK()
 * @method static VanillaSound MOB_WITHER_DEATH()
 * @method static VanillaSound MOB_WITHER_HURT()
 * @method static VanillaSound MOB_WITHER_SHOOT()
 * @method static VanillaSound MOB_WITHER_SPAWN()
 * @method static VanillaSound MOB_WOLF_BARK()
 * @method static VanillaSound MOB_WOLF_DEATH()
 * @method static VanillaSound MOB_WOLF_GROWL()
 * @method static VanillaSound MOB_WOLF_HURT()
 * @method static VanillaSound MOB_WOLF_PANTING()
 * @method static VanillaSound MOB_WOLF_SHAKE()
 * @method static VanillaSound MOB_WOLF_STEP()
 * @method static VanillaSound MOB_WOLF_WHINE()
 * @method static VanillaSound MOB_ZOMBIE_DEATH()
 * @method static VanillaSound MOB_ZOMBIE_HURT()
 * @method static VanillaSound MOB_ZOMBIE_REMEDY()
 * @method static VanillaSound MOB_ZOMBIE_SAY()
 * @method static VanillaSound MOB_ZOMBIE_STEP()
 * @method static VanillaSound MOB_ZOMBIE_UNFECT()
 * @method static VanillaSound MOB_ZOMBIE_WOOD()
 * @method static VanillaSound MOB_ZOMBIE_WOODBREAK()
 * @method static VanillaSound MOB_ZOMBIE_VILLAGER_DEATH()
 * @method static VanillaSound MOB_ZOMBIE_VILLAGER_HURT()
 * @method static VanillaSound MOB_ZOMBIE_VILLAGER_SAY()
 * @method static VanillaSound MOB_ZOMBIEPIG_ZPIG()
 * @method static VanillaSound MOB_ZOMBIEPIG_ZPIGANGRY()
 * @method static VanillaSound MOB_ZOMBIEPIG_ZPIGDEATH()
 * @method static VanillaSound MOB_ZOMBIEPIG_ZPIGHURT()
 * @method static VanillaSound MUSIC_GAME()
 * @method static VanillaSound MUSIC_GAME_CREATIVE()
 * @method static VanillaSound MUSIC_GAME_CREDITS()
 * @method static VanillaSound MUSIC_GAME_END()
 * @method static VanillaSound MUSIC_GAME_ENDBOSS()
 * @method static VanillaSound MUSIC_GAME_NETHER()
 * @method static VanillaSound MUSIC_MENU()
 * @method static VanillaSound NOTE_BASS()
 * @method static VanillaSound NOTE_BASSATTACK()
 * @method static VanillaSound NOTE_BD()
 * @method static VanillaSound NOTE_HARP()
 * @method static VanillaSound NOTE_HAT()
 * @method static VanillaSound NOTE_PLING()
 * @method static VanillaSound NOTE_SNARE()
 * @method static VanillaSound PORTAL_PORTAL()
 * @method static VanillaSound PORTAL_TRIGGER()
 * @method static VanillaSound RANDOM_ANVIL_BREAK()
 * @method static VanillaSound RANDOM_ANVIL_LAND()
 * @method static VanillaSound RANDOM_ANVIL_USE()
 * @method static VanillaSound RANDOM_BOW()
 * @method static VanillaSound RANDOM_BOWHIT()
 * @method static VanillaSound RANDOM_BREAK()
 * @method static VanillaSound RANDOM_BURP()
 * @method static VanillaSound RANDOM_CHESTCLOSED()
 * @method static VanillaSound RANDOM_CHESTOPEN()
 * @method static VanillaSound RANDOM_CLICK()
 * @method static VanillaSound RANDOM_DOOR_CLOSE()
 * @method static VanillaSound RANDOM_DOOR_OPEN()
 * @method static VanillaSound RANDOM_DRINK()
 * @method static VanillaSound RANDOM_EAT()
 * @method static VanillaSound RANDOM_EXPLODE()
 * @method static VanillaSound RANDOM_FIZZ()
 * @method static VanillaSound RANDOM_FUSE()
 * @method static VanillaSound RANDOM_GLASS()
 * @method static VanillaSound RANDOM_HURT()
 * @method static VanillaSound RANDOM_LEVELUP()
 * @method static VanillaSound RANDOM_ORB()
 * @method static VanillaSound RANDOM_POP()
 * @method static VanillaSound RANDOM_POP2()
 * @method static VanillaSound RANDOM_SHULKERBOXCLOSED()
 * @method static VanillaSound RANDOM_SHULKERBOXOPEN()
 * @method static VanillaSound RANDOM_SPLASH()
 * @method static VanillaSound RANDOM_SWIM()
 * @method static VanillaSound RANDOM_TOAST()
 * @method static VanillaSound RANDOM_TOTEM()
 * @method static VanillaSound STEP_CLOTH()
 * @method static VanillaSound STEP_GRASS()
 * @method static VanillaSound STEP_GRAVEL()
 * @method static VanillaSound STEP_LADDER()
 * @method static VanillaSound STEP_SAND()
 * @method static VanillaSound STEP_SLIME()
 * @method static VanillaSound STEP_SNOW()
 * @method static VanillaSound STEP_STONE()
 * @method static VanillaSound STEP_WOOD()
 * @method static VanillaSound TILE_PISTON_IN()
 * @method static VanillaSound TILE_PISTON_OUT()
 * @method static VanillaSound VR_STUTTERTURN()
 */
final class VanillaSounds{
	use RegistryTrait;

	private function __construct(){
		//NOOP
	}

	protected static function register(string $name, VanillaSound $sound) : void{
		self::_registryRegister($name, $sound);
	}

	/**
	 * @param string $name
	 *
	 * @return VanillaSound
	 */
	public static function fromString(string $name) : VanillaSound{
		$result = self::_registryFromString($name);
		assert($result instanceof VanillaSound);
		return $result;
	}

	/**
	 * @return VanillaSound[]
	 */
	public static function getAll() : array{
		return self::_registryGetAll();
	}

	protected static function setup() : void{
		self::register("ambient_weather_lightning_impact", new VanillaSound("ambient.weather.lightning.impact"));
		self::register("ambient_weather_rain", new VanillaSound("ambient.weather.rain"));
		self::register("ambient_weather_thunder", new VanillaSound("ambient.weather.thunder"));
		self::register("block_chorusflower_death", new VanillaSound("block.chorusflower.death"));
		self::register("block_chorusflower_grow", new VanillaSound("block.chorusflower.grow"));
		self::register("block_false_permissions", new VanillaSound("block.false_permissions"));
		self::register("block_itemframe_add_item", new VanillaSound("block.itemframe.add_item"));
		self::register("block_itemframe_break", new VanillaSound("block.itemframe.break"));
		self::register("block_itemframe_place", new VanillaSound("block.itemframe.place"));
		self::register("block_itemframe_remove_item", new VanillaSound("block.itemframe.remove_item"));
		self::register("block_itemframe_rotate_item", new VanillaSound("block.itemframe.rotate_item"));
		self::register("bucket_empty_lava", new VanillaSound("bucket.empty_lava"));
		self::register("bucket_empty_water", new VanillaSound("bucket.empty_water"));
		self::register("bucket_fill_lava", new VanillaSound("bucket.fill_lava"));
		self::register("bucket_fill_water", new VanillaSound("bucket.fill_water"));
		self::register("camera_take_picture", new VanillaSound("camera.take_picture"));
		self::register("cauldron_adddye", new VanillaSound("cauldron.adddye"));
		self::register("cauldron_cleanarmor", new VanillaSound("cauldron.cleanarmor"));
		self::register("cauldron_dyearmor", new VanillaSound("cauldron.dyearmor"));
		self::register("cauldron_explode", new VanillaSound("cauldron.explode"));
		self::register("cauldron_fillpotion", new VanillaSound("cauldron.fillpotion"));
		self::register("cauldron_fillwater", new VanillaSound("cauldron.fillwater"));
		self::register("cauldron_takepotion", new VanillaSound("cauldron.takepotion"));
		self::register("cauldron_takewater", new VanillaSound("cauldron.takewater"));
		self::register("damage_fallbig", new VanillaSound("damage.fallbig"));
		self::register("damage_fallsmall", new VanillaSound("damage.fallsmall"));
		self::register("dig_cloth", new VanillaSound("dig.cloth"));
		self::register("dig_grass", new VanillaSound("dig.grass"));
		self::register("dig_gravel", new VanillaSound("dig.gravel"));
		self::register("dig_sand", new VanillaSound("dig.sand"));
		self::register("dig_snow", new VanillaSound("dig.snow"));
		self::register("dig_stone", new VanillaSound("dig.stone"));
		self::register("dig_wood", new VanillaSound("dig.wood"));
		self::register("elytra_loop", new VanillaSound("elytra.loop"));
		self::register("fire_fire", new VanillaSound("fire.fire"));
		self::register("fire_ignite", new VanillaSound("fire.ignite"));
		self::register("game_player_attack_nodamage", new VanillaSound("game.player.attack.nodamage"));
		self::register("game_player_die", new VanillaSound("game.player.die"));
		self::register("game_player_hurt", new VanillaSound("game.player.hurt"));
		self::register("jump_cloth", new VanillaSound("jump.cloth"));
		self::register("jump_grass", new VanillaSound("jump.grass"));
		self::register("jump_gravel", new VanillaSound("jump.gravel"));
		self::register("jump_sand", new VanillaSound("jump.sand"));
		self::register("jump_slime", new VanillaSound("jump.slime"));
		self::register("jump_snow", new VanillaSound("jump.snow"));
		self::register("jump_stone", new VanillaSound("jump.stone"));
		self::register("jump_wood", new VanillaSound("jump.wood"));
		self::register("liquid_lava", new VanillaSound("liquid.lava"));
		self::register("liquid_lavapop", new VanillaSound("liquid.lavapop"));
		self::register("liquid_water", new VanillaSound("liquid.water"));
		self::register("minecart_base", new VanillaSound("minecart.base"));
		self::register("minecart_inside", new VanillaSound("minecart.inside"));
		self::register("mob_bat_death", new VanillaSound("mob.bat.death"));
		self::register("mob_bat_hurt", new VanillaSound("mob.bat.hurt"));
		self::register("mob_bat_idle", new VanillaSound("mob.bat.idle"));
		self::register("mob_bat_takeoff", new VanillaSound("mob.bat.takeoff"));
		self::register("mob_blaze_breathe", new VanillaSound("mob.blaze.breathe"));
		self::register("mob_blaze_death", new VanillaSound("mob.blaze.death"));
		self::register("mob_blaze_hit", new VanillaSound("mob.blaze.hit"));
		self::register("mob_blaze_shoot", new VanillaSound("mob.blaze.shoot"));
		self::register("mob_cat_hiss", new VanillaSound("mob.cat.hiss"));
		self::register("mob_cat_hit", new VanillaSound("mob.cat.hit"));
		self::register("mob_cat_meow", new VanillaSound("mob.cat.meow"));
		self::register("mob_cat_purr", new VanillaSound("mob.cat.purr"));
		self::register("mob_cat_purreow", new VanillaSound("mob.cat.purreow"));
		self::register("mob_chicken_hurt", new VanillaSound("mob.chicken.hurt"));
		self::register("mob_chicken_plop", new VanillaSound("mob.chicken.plop"));
		self::register("mob_chicken_say", new VanillaSound("mob.chicken.say"));
		self::register("mob_chicken_step", new VanillaSound("mob.chicken.step"));
		self::register("mob_cow_hurt", new VanillaSound("mob.cow.hurt"));
		self::register("mob_cow_milk", new VanillaSound("mob.cow.milk"));
		self::register("mob_cow_say", new VanillaSound("mob.cow.say"));
		self::register("mob_cow_step", new VanillaSound("mob.cow.step"));
		self::register("mob_creeper_death", new VanillaSound("mob.creeper.death"));
		self::register("mob_creeper_say", new VanillaSound("mob.creeper.say"));
		self::register("mob_elderguardian_curse", new VanillaSound("mob.elderguardian.curse"));
		self::register("mob_elderguardian_death", new VanillaSound("mob.elderguardian.death"));
		self::register("mob_elderguardian_hit", new VanillaSound("mob.elderguardian.hit"));
		self::register("mob_elderguardian_idle", new VanillaSound("mob.elderguardian.idle"));
		self::register("mob_enderdragon_death", new VanillaSound("mob.enderdragon.death"));
		self::register("mob_enderdragon_flap", new VanillaSound("mob.enderdragon.flap"));
		self::register("mob_enderdragon_growl", new VanillaSound("mob.enderdragon.growl"));
		self::register("mob_enderdragon_hit", new VanillaSound("mob.enderdragon.hit"));
		self::register("mob_endermen_death", new VanillaSound("mob.endermen.death"));
		self::register("mob_endermen_hit", new VanillaSound("mob.endermen.hit"));
		self::register("mob_endermen_idle", new VanillaSound("mob.endermen.idle"));
		self::register("mob_endermen_portal", new VanillaSound("mob.endermen.portal"));
		self::register("mob_endermen_scream", new VanillaSound("mob.endermen.scream"));
		self::register("mob_endermen_stare", new VanillaSound("mob.endermen.stare"));
		self::register("mob_endermite_hit", new VanillaSound("mob.endermite.hit"));
		self::register("mob_endermite_kill", new VanillaSound("mob.endermite.kill"));
		self::register("mob_endermite_say", new VanillaSound("mob.endermite.say"));
		self::register("mob_endermite_step", new VanillaSound("mob.endermite.step"));
		self::register("mob_evocation_fangs_attack", new VanillaSound("mob.evocation_fangs.attack"));
		self::register("mob_evocation_illager_ambient", new VanillaSound("mob.evocation_illager.ambient"));
		self::register("mob_evocation_illager_cast_spell", new VanillaSound("mob.evocation_illager.cast_spell"));
		self::register("mob_evocation_illager_death", new VanillaSound("mob.evocation_illager.death"));
		self::register("mob_evocation_illager_hurt", new VanillaSound("mob.evocation_illager.hurt"));
		self::register("mob_evocation_illager_prepare_attack", new VanillaSound("mob.evocation_illager.prepare_attack"));
		self::register("mob_evocation_illager_prepare_summon", new VanillaSound("mob.evocation_illager.prepare_summon"));
		self::register("mob_evocation_illager_prepare_wololo", new VanillaSound("mob.evocation_illager.prepare_wololo"));
		self::register("mob_ghast_affectionate_scream", new VanillaSound("mob.ghast.affectionate_scream"));
		self::register("mob_ghast_charge", new VanillaSound("mob.ghast.charge"));
		self::register("mob_ghast_death", new VanillaSound("mob.ghast.death"));
		self::register("mob_ghast_fireball", new VanillaSound("mob.ghast.fireball"));
		self::register("mob_ghast_moan", new VanillaSound("mob.ghast.moan"));
		self::register("mob_ghast_scream", new VanillaSound("mob.ghast.scream"));
		self::register("mob_guardian_ambient", new VanillaSound("mob.guardian.ambient"));
		self::register("mob_guardian_attack_loop", new VanillaSound("mob.guardian.attack_loop"));
		self::register("mob_guardian_death", new VanillaSound("mob.guardian.death"));
		self::register("mob_guardian_flop", new VanillaSound("mob.guardian.flop"));
		self::register("mob_guardian_hit", new VanillaSound("mob.guardian.hit"));
		self::register("mob_guardian_land_death", new VanillaSound("mob.guardian.land_death"));
		self::register("mob_guardian_land_hit", new VanillaSound("mob.guardian.land_hit"));
		self::register("mob_guardian_land_idle", new VanillaSound("mob.guardian.land_idle"));
		self::register("mob_horse_angry", new VanillaSound("mob.horse.angry"));
		self::register("mob_horse_armor", new VanillaSound("mob.horse.armor"));
		self::register("mob_horse_breathe", new VanillaSound("mob.horse.breathe"));
		self::register("mob_horse_death", new VanillaSound("mob.horse.death"));
		self::register("mob_horse_donkey_angry", new VanillaSound("mob.horse.donkey.angry"));
		self::register("mob_horse_donkey_death", new VanillaSound("mob.horse.donkey.death"));
		self::register("mob_horse_donkey_hit", new VanillaSound("mob.horse.donkey.hit"));
		self::register("mob_horse_donkey_idle", new VanillaSound("mob.horse.donkey.idle"));
		self::register("mob_horse_eat", new VanillaSound("mob.horse.eat"));
		self::register("mob_horse_gallop", new VanillaSound("mob.horse.gallop"));
		self::register("mob_horse_hit", new VanillaSound("mob.horse.hit"));
		self::register("mob_horse_idle", new VanillaSound("mob.horse.idle"));
		self::register("mob_horse_jump", new VanillaSound("mob.horse.jump"));
		self::register("mob_horse_land", new VanillaSound("mob.horse.land"));
		self::register("mob_horse_leather", new VanillaSound("mob.horse.leather"));
		self::register("mob_horse_skeleton_death", new VanillaSound("mob.horse.skeleton.death"));
		self::register("mob_horse_skeleton_hit", new VanillaSound("mob.horse.skeleton.hit"));
		self::register("mob_horse_skeleton_idle", new VanillaSound("mob.horse.skeleton.idle"));
		self::register("mob_horse_soft", new VanillaSound("mob.horse.soft"));
		self::register("mob_horse_wood", new VanillaSound("mob.horse.wood"));
		self::register("mob_horse_zombie_death", new VanillaSound("mob.horse.zombie.death"));
		self::register("mob_horse_zombie_hit", new VanillaSound("mob.horse.zombie.hit"));
		self::register("mob_horse_zombie_idle", new VanillaSound("mob.horse.zombie.idle"));
		self::register("mob_husk_ambient", new VanillaSound("mob.husk.ambient"));
		self::register("mob_husk_death", new VanillaSound("mob.husk.death"));
		self::register("mob_husk_hurt", new VanillaSound("mob.husk.hurt"));
		self::register("mob_husk_step", new VanillaSound("mob.husk.step"));
		self::register("mob_irongolem_death", new VanillaSound("mob.irongolem.death"));
		self::register("mob_irongolem_hit", new VanillaSound("mob.irongolem.hit"));
		self::register("mob_irongolem_throw", new VanillaSound("mob.irongolem.throw"));
		self::register("mob_irongolem_walk", new VanillaSound("mob.irongolem.walk"));
		self::register("mob_llama_angry", new VanillaSound("mob.llama.angry"));
		self::register("mob_llama_death", new VanillaSound("mob.llama.death"));
		self::register("mob_llama_eat", new VanillaSound("mob.llama.eat"));
		self::register("mob_llama_hurt", new VanillaSound("mob.llama.hurt"));
		self::register("mob_llama_idle", new VanillaSound("mob.llama.idle"));
		self::register("mob_llama_spit", new VanillaSound("mob.llama.spit"));
		self::register("mob_llama_step", new VanillaSound("mob.llama.step"));
		self::register("mob_llama_swag", new VanillaSound("mob.llama.swag"));
		self::register("mob_magmacube_big", new VanillaSound("mob.magmacube.big"));
		self::register("mob_magmacube_jump", new VanillaSound("mob.magmacube.jump"));
		self::register("mob_magmacube_small", new VanillaSound("mob.magmacube.small"));
		self::register("mob_pig_boost", new VanillaSound("mob.pig.boost"));
		self::register("mob_pig_death", new VanillaSound("mob.pig.death"));
		self::register("mob_pig_say", new VanillaSound("mob.pig.say"));
		self::register("mob_pig_step", new VanillaSound("mob.pig.step"));
		self::register("mob_polarbear_death", new VanillaSound("mob.polarbear.death"));
		self::register("mob_polarbear_hurt", new VanillaSound("mob.polarbear.hurt"));
		self::register("mob_polarbear_idle", new VanillaSound("mob.polarbear.idle"));
		self::register("mob_polarbear_step", new VanillaSound("mob.polarbear.step"));
		self::register("mob_polarbear_warning", new VanillaSound("mob.polarbear.warning"));
		self::register("mob_polarbear_baby_idle", new VanillaSound("mob.polarbear_baby.idle"));
		self::register("mob_rabbit_death", new VanillaSound("mob.rabbit.death"));
		self::register("mob_rabbit_hop", new VanillaSound("mob.rabbit.hop"));
		self::register("mob_rabbit_hurt", new VanillaSound("mob.rabbit.hurt"));
		self::register("mob_rabbit_idle", new VanillaSound("mob.rabbit.idle"));
		self::register("mob_sheep_say", new VanillaSound("mob.sheep.say"));
		self::register("mob_sheep_shear", new VanillaSound("mob.sheep.shear"));
		self::register("mob_sheep_step", new VanillaSound("mob.sheep.step"));
		self::register("mob_shulker_ambient", new VanillaSound("mob.shulker.ambient"));
		self::register("mob_shulker_bullet_hit", new VanillaSound("mob.shulker.bullet.hit"));
		self::register("mob_shulker_close", new VanillaSound("mob.shulker.close"));
		self::register("mob_shulker_close_hurt", new VanillaSound("mob.shulker.close.hurt"));
		self::register("mob_shulker_death", new VanillaSound("mob.shulker.death"));
		self::register("mob_shulker_hurt", new VanillaSound("mob.shulker.hurt"));
		self::register("mob_shulker_open", new VanillaSound("mob.shulker.open"));
		self::register("mob_shulker_shoot", new VanillaSound("mob.shulker.shoot"));
		self::register("mob_shulker_teleport", new VanillaSound("mob.shulker.teleport"));
		self::register("mob_silverfish_hit", new VanillaSound("mob.silverfish.hit"));
		self::register("mob_silverfish_kill", new VanillaSound("mob.silverfish.kill"));
		self::register("mob_silverfish_say", new VanillaSound("mob.silverfish.say"));
		self::register("mob_silverfish_step", new VanillaSound("mob.silverfish.step"));
		self::register("mob_skeleton_death", new VanillaSound("mob.skeleton.death"));
		self::register("mob_skeleton_hurt", new VanillaSound("mob.skeleton.hurt"));
		self::register("mob_skeleton_say", new VanillaSound("mob.skeleton.say"));
		self::register("mob_skeleton_step", new VanillaSound("mob.skeleton.step"));
		self::register("mob_slime_attack", new VanillaSound("mob.slime.attack"));
		self::register("mob_slime_big", new VanillaSound("mob.slime.big"));
		self::register("mob_slime_death", new VanillaSound("mob.slime.death"));
		self::register("mob_slime_hurt", new VanillaSound("mob.slime.hurt"));
		self::register("mob_slime_jump", new VanillaSound("mob.slime.jump"));
		self::register("mob_slime_small", new VanillaSound("mob.slime.small"));
		self::register("mob_slime_squish", new VanillaSound("mob.slime.squish"));
		self::register("mob_snowgolem_death", new VanillaSound("mob.snowgolem.death"));
		self::register("mob_snowgolem_hurt", new VanillaSound("mob.snowgolem.hurt"));
		self::register("mob_snowgolem_shoot", new VanillaSound("mob.snowgolem.shoot"));
		self::register("mob_spider_death", new VanillaSound("mob.spider.death"));
		self::register("mob_spider_say", new VanillaSound("mob.spider.say"));
		self::register("mob_spider_step", new VanillaSound("mob.spider.step"));
		self::register("mob_squid_ambient", new VanillaSound("mob.squid.ambient"));
		self::register("mob_squid_death", new VanillaSound("mob.squid.death"));
		self::register("mob_squid_hurt", new VanillaSound("mob.squid.hurt"));
		self::register("mob_stray_ambient", new VanillaSound("mob.stray.ambient"));
		self::register("mob_stray_death", new VanillaSound("mob.stray.death"));
		self::register("mob_stray_hurt", new VanillaSound("mob.stray.hurt"));
		self::register("mob_stray_step", new VanillaSound("mob.stray.step"));
		self::register("mob_vex_ambient", new VanillaSound("mob.vex.ambient"));
		self::register("mob_vex_charge", new VanillaSound("mob.vex.charge"));
		self::register("mob_vex_death", new VanillaSound("mob.vex.death"));
		self::register("mob_vex_hurt", new VanillaSound("mob.vex.hurt"));
		self::register("mob_villager_death", new VanillaSound("mob.villager.death"));
		self::register("mob_villager_haggle", new VanillaSound("mob.villager.haggle"));
		self::register("mob_villager_hit", new VanillaSound("mob.villager.hit"));
		self::register("mob_villager_idle", new VanillaSound("mob.villager.idle"));
		self::register("mob_villager_no", new VanillaSound("mob.villager.no"));
		self::register("mob_villager_yes", new VanillaSound("mob.villager.yes"));
		self::register("mob_vindicator_death", new VanillaSound("mob.vindicator.death"));
		self::register("mob_vindicator_hurt", new VanillaSound("mob.vindicator.hurt"));
		self::register("mob_vindicator_idle", new VanillaSound("mob.vindicator.idle"));
		self::register("mob_witch_ambient", new VanillaSound("mob.witch.ambient"));
		self::register("mob_witch_death", new VanillaSound("mob.witch.death"));
		self::register("mob_witch_drink", new VanillaSound("mob.witch.drink"));
		self::register("mob_witch_hurt", new VanillaSound("mob.witch.hurt"));
		self::register("mob_witch_throw", new VanillaSound("mob.witch.throw"));
		self::register("mob_wither_ambient", new VanillaSound("mob.wither.ambient"));
		self::register("mob_wither_break_block", new VanillaSound("mob.wither.break_block"));
		self::register("mob_wither_death", new VanillaSound("mob.wither.death"));
		self::register("mob_wither_hurt", new VanillaSound("mob.wither.hurt"));
		self::register("mob_wither_shoot", new VanillaSound("mob.wither.shoot"));
		self::register("mob_wither_spawn", new VanillaSound("mob.wither.spawn"));
		self::register("mob_wolf_bark", new VanillaSound("mob.wolf.bark"));
		self::register("mob_wolf_death", new VanillaSound("mob.wolf.death"));
		self::register("mob_wolf_growl", new VanillaSound("mob.wolf.growl"));
		self::register("mob_wolf_hurt", new VanillaSound("mob.wolf.hurt"));
		self::register("mob_wolf_panting", new VanillaSound("mob.wolf.panting"));
		self::register("mob_wolf_shake", new VanillaSound("mob.wolf.shake"));
		self::register("mob_wolf_step", new VanillaSound("mob.wolf.step"));
		self::register("mob_wolf_whine", new VanillaSound("mob.wolf.whine"));
		self::register("mob_zombie_death", new VanillaSound("mob.zombie.death"));
		self::register("mob_zombie_hurt", new VanillaSound("mob.zombie.hurt"));
		self::register("mob_zombie_remedy", new VanillaSound("mob.zombie.remedy"));
		self::register("mob_zombie_say", new VanillaSound("mob.zombie.say"));
		self::register("mob_zombie_step", new VanillaSound("mob.zombie.step"));
		self::register("mob_zombie_unfect", new VanillaSound("mob.zombie.unfect"));
		self::register("mob_zombie_wood", new VanillaSound("mob.zombie.wood"));
		self::register("mob_zombie_woodbreak", new VanillaSound("mob.zombie.woodbreak"));
		self::register("mob_zombie_villager_death", new VanillaSound("mob.zombie_villager.death"));
		self::register("mob_zombie_villager_hurt", new VanillaSound("mob.zombie_villager.hurt"));
		self::register("mob_zombie_villager_say", new VanillaSound("mob.zombie_villager.say"));
		self::register("mob_zombiepig_zpig", new VanillaSound("mob.zombiepig.zpig"));
		self::register("mob_zombiepig_zpigangry", new VanillaSound("mob.zombiepig.zpigangry"));
		self::register("mob_zombiepig_zpigdeath", new VanillaSound("mob.zombiepig.zpigdeath"));
		self::register("mob_zombiepig_zpighurt", new VanillaSound("mob.zombiepig.zpighurt"));
		self::register("music_game", new VanillaSound("music.game"));
		self::register("music_game_creative", new VanillaSound("music.game.creative"));
		self::register("music_game_credits", new VanillaSound("music.game.credits"));
		self::register("music_game_end", new VanillaSound("music.game.end"));
		self::register("music_game_endboss", new VanillaSound("music.game.endboss"));
		self::register("music_game_nether", new VanillaSound("music.game.nether"));
		self::register("music_menu", new VanillaSound("music.menu"));
		self::register("note_bass", new VanillaSound("note.bass"));
		self::register("note_bassattack", new VanillaSound("note.bassattack"));
		self::register("note_bd", new VanillaSound("note.bd"));
		self::register("note_harp", new VanillaSound("note.harp"));
		self::register("note_hat", new VanillaSound("note.hat"));
		self::register("note_pling", new VanillaSound("note.pling"));
		self::register("note_snare", new VanillaSound("note.snare"));
		self::register("portal_portal", new VanillaSound("portal.portal"));
		self::register("portal_trigger", new VanillaSound("portal.trigger"));
		self::register("random_anvil_break", new VanillaSound("random.anvil_break"));
		self::register("random_anvil_land", new VanillaSound("random.anvil_land"));
		self::register("random_anvil_use", new VanillaSound("random.anvil_use"));
		self::register("random_bow", new VanillaSound("random.bow"));
		self::register("random_bowhit", new VanillaSound("random.bowhit"));
		self::register("random_break", new VanillaSound("random.break"));
		self::register("random_burp", new VanillaSound("random.burp"));
		self::register("random_chestclosed", new VanillaSound("random.chestclosed"));
		self::register("random_chestopen", new VanillaSound("random.chestopen"));
		self::register("random_click", new VanillaSound("random.click"));
		self::register("random_door_close", new VanillaSound("random.door_close"));
		self::register("random_door_open", new VanillaSound("random.door_open"));
		self::register("random_drink", new VanillaSound("random.drink"));
		self::register("random_eat", new VanillaSound("random.eat"));
		self::register("random_explode", new VanillaSound("random.explode"));
		self::register("random_fizz", new VanillaSound("random.fizz"));
		self::register("random_fuse", new VanillaSound("random.fuse"));
		self::register("random_glass", new VanillaSound("random.glass"));
		self::register("random_hurt", new VanillaSound("random.hurt"));
		self::register("random_levelup", new VanillaSound("random.levelup"));
		self::register("random_orb", new VanillaSound("random.orb"));
		self::register("random_pop", new VanillaSound("random.pop"));
		self::register("random_pop2", new VanillaSound("random.pop2"));
		self::register("random_shulkerboxclosed", new VanillaSound("random.shulkerboxclosed"));
		self::register("random_shulkerboxopen", new VanillaSound("random.shulkerboxopen"));
		self::register("random_splash", new VanillaSound("random.splash"));
		self::register("random_swim", new VanillaSound("random.swim"));
		self::register("random_toast", new VanillaSound("random.toast"));
		self::register("random_totem", new VanillaSound("random.totem"));
		self::register("step_cloth", new VanillaSound("step.cloth"));
		self::register("step_grass", new VanillaSound("step.grass"));
		self::register("step_gravel", new VanillaSound("step.gravel"));
		self::register("step_ladder", new VanillaSound("step.ladder"));
		self::register("step_sand", new VanillaSound("step.sand"));
		self::register("step_slime", new VanillaSound("step.slime"));
		self::register("step_snow", new VanillaSound("step.snow"));
		self::register("step_stone", new VanillaSound("step.stone"));
		self::register("step_wood", new VanillaSound("step.wood"));
		self::register("tile_piston_in", new VanillaSound("tile.piston.in"));
		self::register("tile_piston_out", new VanillaSound("tile.piston.out"));
		self::register("vr_stutterturn", new VanillaSound("vr.stutterturn"));
	}
}