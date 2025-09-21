<?php

namespace php\panel\app\Http\Requests\Admin;

use php\panel\app\Http\Requests\Admin\AdminFormRequest;
use php\panel\app\Models\Mount;

class MountFormRequest extends AdminFormRequest
{
    /**
     * Set up the validation rules to use for these requests.
     */
    public function rules(): array
    {
        if ($this->method() === 'PATCH') {
            return Mount::getRulesForUpdate($this->route()->parameter('mount')->id);
        }

        return Mount::getRules();
    }
}
