<?php

namespace php\panel\app\Services\Eggs;

use php\panel\app\Models\Egg;
use php\panel\app\Contracts\Repository\EggRepositoryInterface;
use php\panel\app\Exceptions\Service\Egg\NoParentConfigurationFoundException;
use function Pterodactyl\Services\Eggs\array_get;
use function Pterodactyl\Services\Eggs\trans;

class EggUpdateService
{
    /**
     * EggUpdateService constructor.
     */
    public function __construct(protected EggRepositoryInterface $repository)
    {
    }

    /**
     * Update a service option.
     *
     * @throws \php\panel\app\Exceptions\Model\DataValidationException
     * @throws \php\panel\app\Exceptions\Repository\RecordNotFoundException
     * @throws NoParentConfigurationFoundException
     */
    public function handle(Egg $egg, array $data): void
    {
        if (!is_null(array_get($data, 'config_from'))) {
            $results = $this->repository->findCountWhere([
                ['nest_id', '=', $egg->nest_id],
                ['id', '=', array_get($data, 'config_from')],
            ]);

            if ($results !== 1) {
                throw new NoParentConfigurationFoundException(trans('exceptions.nest.egg.must_be_child'));
            }
        }

        // TODO(dane): Once the admin UI is done being reworked and this is exposed
        //  in said UI, remove this so that you can actually update the denylist.
        unset($data['file_denylist']);

        $this->repository->withoutFreshModel()->update($egg->id, $data);
    }
}
