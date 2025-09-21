<?php

namespace php\panel\app\Facades;

use Illuminate\Support\Facades\Facade;
use php\panel\app\Services\Activity\ActivityLogService;

class Activity extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActivityLogService::class;
    }
}
