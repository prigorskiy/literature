<?php

declare(strict_types=1);

namespace app\exceptions;

use yii\web\HttpException;

class ConflictException extends HttpException
{
    public function __construct($message = 'Conflict', $code = 0, \Exception $previous = null)
    {
        parent::__construct(409, $message, $code, $previous);
    }
}
