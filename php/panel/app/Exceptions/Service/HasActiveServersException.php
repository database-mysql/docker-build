<?php

namespace php\panel\app\Exceptions\Service;

use Illuminate\Http\Response;
use php\panel\app\Exceptions\DisplayException;

class HasActiveServersException extends DisplayException
{
    public function getStatusCode(): int
    {
        return Response::HTTP_BAD_REQUEST;
    }
}
