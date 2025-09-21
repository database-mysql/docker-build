<?php

namespace php\panel\app\Transformers\Api\Application;

use League\Fractal\Resource\Item;
use php\panel\app\Transformers\Api\Application\BaseTransformer;
use php\panel\app\Transformers\Api\Application\EggVariableTransformer;
use php\panel\app\Models\EggVariable;
use League\Fractal\Resource\NullResource;
use php\panel\app\Services\Acl\Api\AdminAcl;
use Pterodactyl\Transformers\Api\Application\ServerVariable;

class ServerVariableTransformer extends BaseTransformer
{
    /**
     * List of resources that can be included.
     */
    protected array $availableIncludes = ['parent'];

    /**
     * Return the resource name for the JSONAPI output.
     */
    public function getResourceName(): string
    {
        return ServerVariable::RESOURCE_NAME;
    }

    /**
     * Return a generic transformed server variable array.
     */
    public function transform(EggVariable $variable): array
    {
        return $variable->toArray();
    }

    /**
     * Return the parent service variable data.
     *
     * @throws \php\panel\app\Exceptions\Transformer\InvalidTransformerLevelException
     */
    public function includeParent(EggVariable $variable): Item|NullResource
    {
        if (!$this->authorize(AdminAcl::RESOURCE_EGGS)) {
            return $this->null();
        }

        $variable->loadMissing('variable');

        return $this->item($variable->getRelation('variable'), $this->makeTransformer(EggVariableTransformer::class), 'variable');
    }
}
