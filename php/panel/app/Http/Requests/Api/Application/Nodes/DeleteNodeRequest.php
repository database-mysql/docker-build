<?php

namespace php\panel\app\Http\Requests\Api\Application\Nodes;

use php\panel\app\Services\Acl\Api\AdminAcl;
use php\panel\app\Http\Requests\Api\Application\ApplicationApiRequest;

class DeleteNodeRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_NODES;

    protected int $permission = AdminAcl::WRITE;
}
