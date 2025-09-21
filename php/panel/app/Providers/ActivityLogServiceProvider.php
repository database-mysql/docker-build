<?php

namespace php\panel\app\Providers;

use Illuminate\Support\ServiceProvider;
use php\panel\app\Services\Activity\ActivityLogBatchService;
use php\panel\app\Services\Activity\ActivityLogTargetableService;

class ActivityLogServiceProvider extends ServiceProvider
{
    /**
     * Registers the necessary activity logger singletons scoped to the individual
     * request instances.
     */
    public function register()
    {
        $this->app->scoped(ActivityLogBatchService::class);
        $this->app->scoped(ActivityLogTargetableService::class);
    }
}
