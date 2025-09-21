<?php

namespace php\panel\app\Exceptions\Http\Server;

use php\panel\app\Exceptions\DisplayException;

class FileSizeTooLargeException extends DisplayException
{
    /**
     * FileSizeTooLargeException constructor.
     */
    public function __construct()
    {
        parent::__construct('您试图打开的文件太大，无法在文件编辑器中查看。');
    }
}
