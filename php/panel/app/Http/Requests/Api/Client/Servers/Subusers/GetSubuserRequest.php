<?php

namespace php\panel\app\Http\Requests\Api\Client\Servers\Subusers;

use php\panel\app\Http\Requests\Api\Client\Servers\Subusers\SubuserRequest;
use php\panel\app\Models\Permission;

class GetSubuserRequest extends SubuserRequest
{
    /**
     * Confirm that a user is able to view subusers for the specified server.
     */
    public function permission(): string
    {
        return Permission::ACTION_USER_READ;
    }
}
