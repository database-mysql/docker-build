<?php

namespace php\panel\app\Http\Requests\Api\Client\Servers\Settings;

use Webmozart\Assert\Assert;
use php\panel\app\Models\Server;
use Illuminate\Validation\Rule;
use php\panel\app\Models\Permission;
use php\panel\app\Contracts\Http\ClientPermissionsRequest;
use php\panel\app\Http\Requests\Api\Client\ClientApiRequest;

class SetDockerImageRequest extends ClientApiRequest implements ClientPermissionsRequest
{
    public function permission(): string
    {
        return Permission::ACTION_STARTUP_DOCKER_IMAGE;
    }

    public function rules(): array
    {
        /** @var Server $server */
        $server = $this->route()->parameter('server');

        Assert::isInstanceOf($server, Server::class);

        return [
            'docker_image' => ['required', 'string', 'max:191', Rule::in(array_values($server->egg->docker_images))],
        ];
    }
}
