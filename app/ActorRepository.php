<?php

namespace App;

use App\Interfaces\ActorRepositoryInterface;
use App\Models\Actor;
use Illuminate\Database\Eloquent\Collection;

class ActorRepository implements ActorRepositoryInterface
{
    /**
     * @return Collection
     */
    public function getActors(): Collection
    {
        return Actor::query()->latest()->get();
    }

    /**
     * @param array $params
     * @param array $data
     * @return void
     */
    public function createActor(array $params, array $data): void
    {
        Actor::query()->create(array_merge($params, $data));
    }
}