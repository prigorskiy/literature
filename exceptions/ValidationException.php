<?php

declare(strict_types=1);

namespace app\exceptions;

use yii\base\Model;
use yii\web\HttpException;

class ValidationException extends HttpException
{
    private array $errors;

    public function __construct(Model $model, $message = 'Validation failed', $code = 0, \Exception $previous = null)
    {
        $this->errors = $model->errors;
        parent::__construct(422, $message, $code, $previous);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
