<?php

namespace php\panel\app\Http\Controllers\Api\Client\Servers;

use Illuminate\Http\Response;
use php\panel\app\Models\Server;
use php\panel\app\Facades\Activity;
use php\panel\app\Repositories\Wings\DaemonPowerRepository;
use php\panel\app\Http\Controllers\Api\Client\ClientApiController;
use php\panel\app\Http\Requests\Api\Client\Servers\SendPowerRequest;

class PowerController extends ClientApiController
{
    /**
     * PowerController constructor.
     */
    public function __construct(private DaemonPowerRepository $repository)
    {
        parent::__construct();
    }

    /**
     * Send a power action to a server.
     */
    public function index(SendPowerRequest $request, Server $server): Response
    {
        $this->repository->setServer($server)->send(
            $request->input('signal')
        );

        Activity::event(strtolower("server:power.{$request->input('signal')}"))->log();

        return $this->returnNoContent();
    }
}
