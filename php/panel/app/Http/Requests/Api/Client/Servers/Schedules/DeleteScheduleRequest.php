<?php

namespace php\panel\app\Http\Requests\Api\Client\Servers\Schedules;

use php\panel\app\Http\Requests\Api\Client\Servers\Schedules\ViewScheduleRequest;
use php\panel\app\Models\Permission;

class DeleteScheduleRequest extends ViewScheduleRequest
{
    public function permission(): string
    {
        return Permission::ACTION_SCHEDULE_DELETE;
    }
}
