<?php

namespace php\panel\app\Repositories\Eloquent;

use php\panel\app\Models\User;
use php\panel\app\Contracts\Repository\UserRepositoryInterface;
use php\panel\app\Repositories\Eloquent\EloquentRepository;

class UserRepository extends EloquentRepository implements UserRepositoryInterface
{
    /**
     * Return the model backing this repository.
     */
    public function model(): string
    {
        return User::class;
    }
}
