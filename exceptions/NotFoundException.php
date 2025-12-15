<?php

declare(strict_types=1);

namespace app\exceptions;

use yii\web\HttpException;

class NotFoundException extends HttpException
{
    public function __construct($message = 'Resource not found', $code = 0, \Exception $previous = null)
    {
        parent::__construct(404, $message, $code, $previous);
    }
}
