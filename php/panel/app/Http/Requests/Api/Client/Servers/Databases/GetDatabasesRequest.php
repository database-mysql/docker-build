<?php

namespace php\panel\app\Http\Requests\Api\Client\Servers\Databases;

use php\panel\app\Models\Permission;
use php\panel\app\Contracts\Http\ClientPermissionsRequest;
use php\panel\app\Http\Requests\Api\Client\ClientApiRequest;

class GetDatabasesRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permission::ACTION_DATABASE_READ;
    }
}
