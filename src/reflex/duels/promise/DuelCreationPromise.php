<?php

declare(strict_types=1);

namespace reflex\duels\promise;

use pocketmine\promise\Promise;
use pocketmine\promise\PromiseResolver;
use reflex\duels\modes\Duel;

final class DuelCreationPromise {
    private PromiseResolver $resolver;

    public function __construct(){
        $this->resolver = new PromiseResolver();
    }

    public function getPromise() : Promise{
        return $this->resolver->getPromise();
    }

    public function resolve(Duel $duel) : void{
        $this->resolver->resolve($duel);
    }

    public function reject() : void{
        $this->resolver->reject();
    }
}