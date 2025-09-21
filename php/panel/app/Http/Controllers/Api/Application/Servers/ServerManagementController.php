<?php

namespace php\panel\app\Http\Controllers\Api\Application\Servers;

use Illuminate\Http\Response;
use php\panel\app\Models\Server;
use php\panel\app\Services\Servers\SuspensionService;
use php\panel\app\Services\Servers\ReinstallServerService;
use php\panel\app\Http\Requests\Api\Application\Servers\ServerWriteRequest;
use php\panel\app\Http\Controllers\Api\Application\ApplicationApiController;

class ServerManagementController extends ApplicationApiController
{
    /**
     * ServerManagementController constructor.
     */
    public function __construct(
        private ReinstallServerService $reinstallServerService,
        private SuspensionService $suspensionService,
    ) {
        parent::__construct();
    }

    /**
     * Suspend a server on the Panel.
     *
     * @throws \Throwable
     */
    public function suspend(ServerWriteRequest $request, Server $server): Response
    {
        $this->suspensionService->toggle($server);

        return $this->returnNoContent();
    }

    /**
     * Unsuspend a server on the Panel.
     *
     * @throws \Throwable
     */
    public function unsuspend(ServerWriteRequest $request, Server $server): Response
    {
        $this->suspensionService->toggle($server, SuspensionService::ACTION_UNSUSPEND);

        return $this->returnNoContent();
    }

    /**
     * Mark a server as needing to be reinstalled.
     *
     * @throws \php\panel\app\Exceptions\DisplayException
     * @throws \php\panel\app\Exceptions\Model\DataValidationException
     * @throws \php\panel\app\Exceptions\Repository\RecordNotFoundException
     */
    public function reinstall(ServerWriteRequest $request, Server $server): Response
    {
        $this->reinstallServerService->handle($server);

        return $this->returnNoContent();
    }
}
