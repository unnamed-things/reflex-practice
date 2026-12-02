<?php

declare(strict_types=1);

namespace reflex\duels;

use reflex\duels\modes\DuelMode;
use reflex\duels\configuration\DuelMapConfiguration;
use pocketmine\utils\Config;
use Symfony\Component\Filesystem\Path;

final class DuelsPool
{
    /** @var array<string, DuelMapConfiguration> */
    private array $configurations = [];

    public function __construct(string $settingsPath)
    {
        $selected = 0;
        $selectValue = function (array $data, string $key) use (&$selected): mixed {
            ++$selected;
            return $data[$key];
        };

        foreach (array_diff(scandir($settingsPath), ["..", "."]) as $configuration) {
            $location = Path::join($settingsPath, $configuration);
            if (!(file_exists(Path::join($location, "map")) && file_exists(Path::join($location, "config.json")))) {
                continue;
            }

            $configuration = (new Config(Path::join($location, "config.json"), Config::JSON))->getAll();
            $modes = [];
            foreach ($selectValue($configuration, "modes") as $modeName) {
                $modes[] = DuelMode::from($modeName);
            }
            $name = $selectValue($configuration, "name");
            $this->configurations[$name] = new DuelMapConfiguration(
                $name,
                $modes,
                $selectValue($configuration, "spawns"),
                Path::join($location, "map"),
                count($configuration) > $selected ? array_slice($configuration, $selected) : null
            );
            $selected = 0;
        }
    }

    public function getRandomConfiguration(DuelMode $mode): ?DuelMapConfiguration
    {
        $configurations = [];
        foreach ($this->configurations as $configuration) {
            foreach ($configuration->getModes() as $configurationMode) {
                if ($mode === $configurationMode) {
                    $configurations[] = $configuration;
                }
            }
        }
        return $configurations[array_rand($configurations)] ?? null;
    }
}