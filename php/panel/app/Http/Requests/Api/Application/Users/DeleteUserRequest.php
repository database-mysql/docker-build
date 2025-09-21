<?php

namespace php\panel\app\Http\Requests\Api\Application\Users;

use php\panel\app\Services\Acl\Api\AdminAcl;
use php\panel\app\Http\Requests\Api\Application\ApplicationApiRequest;

class DeleteUserRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_USERS;

    protected int $permission = AdminAcl::WRITE;
}
