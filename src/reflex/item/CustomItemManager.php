<?php

declare(strict_types=1);

namespace reflex\item;

use reflex\Reflex;
use reflex\item\listener\CustomItemListener;

final class CustomItemManager
{
    public static function init(Reflex $plugin): void
    {
        $plugin->getServer()
            ->getPluginManager()
            ->registerEvents(new CustomItemListener(), $plugin);
    }
}