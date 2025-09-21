<?php

namespace php\panel\app\Http\Requests\Api\Application\Servers\Databases;

use php\panel\app\Http\Requests\Api\Application\Servers\Databases\GetServerDatabasesRequest;
use php\panel\app\Services\Acl\Api\AdminAcl;

class ServerDatabaseWriteRequest extends GetServerDatabasesRequest
{
    protected int $permission = AdminAcl::WRITE;
}
