<?php

namespace php\panel\app\Http\Requests\Api\Client\Servers\Network;

use php\panel\app\Models\Permission;
use php\panel\app\Http\Requests\Api\Client\ClientApiRequest;

class NewAllocationRequest extends ClientApiRequest
{
    public function permission(): string
    {
        return Permission::ACTION_ALLOCATION_CREATE;
    }
}
