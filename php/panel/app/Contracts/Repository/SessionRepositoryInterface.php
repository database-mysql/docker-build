<?php

namespace php\panel\app\Contracts\Repository;

use Illuminate\Support\Collection;
use php\panel\app\Contracts\Repository\RepositoryInterface;

interface SessionRepositoryInterface extends RepositoryInterface
{
    /**
     * Return all the active sessions for a user.
     */
    public function getUserSessions(int $user): Collection;

    /**
     * Delete a session for a given user.
     */
    public function deleteUserSession(int $user, string $session): ?int;
}
