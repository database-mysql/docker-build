<?php

namespace php\panel\app\Http\Requests\Api\Application\Locations;

use php\panel\app\Http\Requests\Api\Application\Locations\StoreLocationRequest;
use php\panel\app\Models\Location;
use function Pterodactyl\Http\Requests\Api\Application\Locations\collect;

class UpdateLocationRequest extends StoreLocationRequest
{
    /**
     * Rules to validate this request against.
     */
    public function rules(): array
    {
        $locationId = $this->route()->parameter('location')->id;

        return collect(Location::getRulesForUpdate($locationId))->only([
            'short',
            'long',
        ])->toArray();
    }
}
