<?php

namespace php\panel\app\Events\User;

use php\panel\app\Models\User;
use php\panel\app\Events\Event;
use Illuminate\Queue\SerializesModels;

class Deleting extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public User $user)
    {
    }
}
