<?php

namespace php\panel\app\Http\Requests\Api\Client\Servers\Subusers;

use php\panel\app\Http\Requests\Api\Client\Servers\Subusers\SubuserRequest;
use php\panel\app\Models\Permission;

class DeleteSubuserRequest extends SubuserRequest
{
    public function permission(): string
    {
        return Permission::ACTION_USER_DELETE;
    }
}
