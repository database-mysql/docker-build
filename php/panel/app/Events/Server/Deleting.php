<?php

namespace php\panel\app\Events\Server;

use php\panel\app\Events\Event;
use php\panel\app\Models\Server;
use Illuminate\Queue\SerializesModels;

class Deleting extends Event
{
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Server $server)
    {
    }
}
