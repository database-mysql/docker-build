<?php

namespace php\panel\app\Exceptions;

use Spatie\Ignition\Contracts\Solution;
use Spatie\Ignition\Contracts\ProvidesSolution;

class ManifestDoesNotExistException extends \Exception implements ProvidesSolution
{
    public function getSolution(): Solution
    {
        return new \php\panel\app\Exceptions\Solutions\ManifestDoesNotExistSolution();
    }
}
