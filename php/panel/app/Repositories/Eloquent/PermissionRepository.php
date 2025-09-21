<?php

namespace php\panel\app\Repositories\Eloquent;

use php\panel\app\Repositories\Eloquent\EloquentRepository;
use php\panel\app\Contracts\Repository\PermissionRepositoryInterface;

class PermissionRepository extends EloquentRepository implements PermissionRepositoryInterface
{
    /**
     * Return the model backing this repository.
     *
     * @throws \Exception
     */
    public function model(): string
    {
        throw new \Exception('This functionality is not implemented.');
    }
}
