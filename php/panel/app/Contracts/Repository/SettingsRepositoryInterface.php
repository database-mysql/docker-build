<?php

namespace php\panel\app\Contracts\Repository;

use php\panel\app\Contracts\Repository\RepositoryInterface;

interface SettingsRepositoryInterface extends RepositoryInterface
{
    /**
     * Store a new persistent setting in the database.
     *
     * @throws \php\panel\app\Exceptions\Model\DataValidationException
     * @throws \php\panel\app\Exceptions\Repository\RecordNotFoundException
     */
    public function set(string $key, ?string $value = null);

    /**
     * Retrieve a persistent setting from the database.
     */
    public function get(string $key, mixed $default): mixed;

    /**
     * Remove a key from the database cache.
     */
    public function forget(string $key);
}
