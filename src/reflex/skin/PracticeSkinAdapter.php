<?php


declare(strict_types=1);

namespace reflex\skin;

use pocketmine\entity\Skin;
use pocketmine\network\mcpe\convert\LegacySkinAdapter;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;

class PracticeSkinAdapter extends LegacySkinAdapter
{
    public function fromSkinData(SkinData $data): Skin
    {
        if ($data->isPersona()) {
            return SkinManager::getSkin();
        }

        return parent::fromSkinData($data);
    }
}
