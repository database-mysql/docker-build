<?php

namespace php\panel\app\Contracts\Core;

use php\panel\app\Events\Event;

interface ReceivesEvents
{
    /**
     * Handles receiving an event from the application.
     */
    public function handle(Event $notification): void;
}
