<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface ActorRepositoryInterface
{
    /**
     * @return Collection
     */
    public function getActors(): Collection;

    /**
     * @param array $params
     * @param array $data
     * @return void
     */
    public function createActor(array $params, array $data): void;
}