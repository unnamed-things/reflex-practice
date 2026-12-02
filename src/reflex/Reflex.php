<?php

declare(strict_types=1);

namespace reflex;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use pocketmine\world\generator\GeneratorManager;
use reflex\command\CommandManager;
use reflex\configuration\Configuration;
use reflex\cooldown\CooldownManager;
use reflex\entity\EntityManager;
use reflex\ffa\FFAManager;
use reflex\duels\DuelsManager;
use reflex\item\CustomItemManager;
use reflex\listener\PracticeListener;
use reflex\lobby\LobbyManager;
use reflex\permission\PermissionRegistry;
use reflex\player\PlayerListener;
use reflex\player\PracticePlayer;
use reflex\provider\{Provider, SQLiteProvider};
use reflex\settings\SettingsManager;
use reflex\shop\ShopManager;
use reflex\task\BroadcastMessagesTask;
use reflex\webhook\TelegramWebhook;
use reflex\util\Translator;
use reflex\cosmetics\CosmeticsManager;
use reflex\resourcepack\ResourcePackManager;
use reflex\generator\VoidGenerator;
use reflex\logger\ClientConsoleLogger;
use reflex\skin\SkinManager;
use IvanCraft623\RankSystem\tag\TagManager;
use IvanCraft623\RankSystem\tag\Tag;
use IvanCraft623\RankSystem\session\Session;
use muqsit\simplepackethandler\SimplePacketHandler;
use muqsit\simplepackethandler\interceptor\IPacketInterceptor;
use RuntimeException;

final class Reflex extends PluginBase {
    use SingletonTrait;

    private Provider $provider;
    private CommandManager $commandManager;
    private LobbyManager $lobbyManager;
    private CooldownManager $cooldownManager;
    private FFAManager $ffaManager;
    private DuelsManager $duelsManager;
    private CosmeticsManager $cosmeticsManager;
    private ResourcePackManager $resourcePackManager;
    private IPacketInterceptor $packetInterceptor;

    protected function onLoad(): void {
        $autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
        if (!is_file($autoload)) throw new RuntimeException("Vendor autoloader not found at $autoload.");
        require_once $autoload;

        self::setInstance($this);

        Configuration::init($this);
        Translator::init($this);
        EntityManager::init();
        TelegramWebhook::init();
        PermissionRegistry::registerAll();

        $this->provider = new SQLiteProvider($this->getDataFolder());
        $this->packetInterceptor = SimplePacketHandler::createInterceptor($this);
    }

    protected function onEnable(): void {
        $this->registerManagers();
        $this->registerListeners();
        $this->registerGenerator();
        $this->registerRankSystemTags();
        $this->scheduleTasks();
    }

    private function registerManagers(): void {
        $this->commandManager = new CommandManager($this);
        $this->lobbyManager = new LobbyManager($this);
        $this->cooldownManager = new CooldownManager($this);
        $this->ffaManager = new FFAManager($this);
        $this->duelsManager = new DuelsManager($this);
        $this->cosmeticsManager = new CosmeticsManager($this);
        $this->resourcePackManager = new ResourcePackManager($this);
        
        CustomItemManager::init($this);
        SettingsManager::init($this);
        ShopManager::init();
        SkinManager::init($this);
        ClientConsoleLogger::init($this);
    }

    private function registerRankSystemTags(): void {
        TagManager::getInstance()->registerTag(
            new Tag(
                "nametag_platform-icon",
                static function(Session $user): string {
                    /** @var PracticePlayer $player */
                    $player = $user->getPlayer();
                    return $player->getPlatformIcon();
                }
            )
        );
        
        TagManager::getInstance()->registerTag(
            new Tag(
                "chat_tag",
                static function(Session $user): string {
                    /** @var PracticePlayer $player */
                    $player = $user->getPlayer();
                    return Reflex::getInstance()->getCosmeticsManager()->getTagManager()->getFormattedTag($player);
                }
            )
        );
    }

    private function registerListeners(): void {
        $pm = $this->getServer()->getPluginManager();

        $pm->registerEvents(new PlayerListener($this->provider), $this);
        $pm->registerEvents(new PracticeListener($this), $this);
    }
    
    private function registerGenerator(): void {
	GeneratorManager::getInstance()->addGenerator(VoidGenerator::class, 'void', fn () => null, true);
    }

    private function scheduleTasks(): void {
        $this->getScheduler()->scheduleRepeatingTask(
            new BroadcastMessagesTask(),
            Configuration::getSettings()["broadcast-delay"]
        );
    }

    public function getProvider(): Provider {
        return $this->provider;
    }

    public function getCommandManager(): CommandManager {
        return $this->commandManager;
    }

    public function getLobbyManager(): LobbyManager {
        return $this->lobbyManager;
    }

    public function getCooldownManager(): CooldownManager {
        return $this->cooldownManager;
    }

    public function getFFAManager(): FFAManager {
        return $this->ffaManager;
    }
    
    public function getDuelsManager(): DuelsManager {
        return $this->duelsManager;
    }
    
    public function getCosmeticsManager(): CosmeticsManager {
        return $this->cosmeticsManager;
    }
    
    public function getResourcePackManager(): ResourcePackManager {
        return $this->resourcePackManager;
    }
    
    public function getPacketInterceptor(): IPacketInterceptor {
        return $this->packetInterceptor;
    }
    
    protected function onDisable(): void {
        ClientConsoleLogger::close($this);
    }
}