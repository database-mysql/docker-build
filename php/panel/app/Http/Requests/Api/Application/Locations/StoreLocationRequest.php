<?php

namespace php\panel\app\Http\Requests\Api\Application\Locations;

use php\panel\app\Models\Location;
use php\panel\app\Services\Acl\Api\AdminAcl;
use php\panel\app\Http\Requests\Api\Application\ApplicationApiRequest;
use function Pterodactyl\Http\Requests\Api\Application\Locations\collect;

class StoreLocationRequest extends ApplicationApiRequest
{
    protected ?string $resource = AdminAcl::RESOURCE_LOCATIONS;

    protected int $permission = AdminAcl::WRITE;

    /**
     * Rules to validate the request against.
     */
    public function rules(): array
    {
        return collect(Location::getRules())->only([
            'long',
            'short',
        ])->toArray();
    }

    /**
     * Rename fields to be more clear in error messages.
     */
    public function attributes(): array
    {
        return [
            'long' => 'Location Description',
            'short' => 'Location Identifier',
        ];
    }
}
