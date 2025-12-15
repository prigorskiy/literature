<?php

declare(strict_types=1);

namespace app\controllers;

use OpenApi\Annotations as OA;
use Yii;
use yii\web\Controller;
use yii\helpers\Url;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *      title="Literature API",
 *      version = "1.0",
 *      description="REST API для книжного магазина",
 *    )
 * )
 */
class SwaggerController extends Controller
{
    public function actions(): array
    {
        return [
            'index' => [
                'class' => 'light\swagger\SwaggerAction',
                'restUrl' => Url::to(['swagger/json']),
            ],
            'json' => [
                'class' => 'light\swagger\SwaggerApiAction',
                'scanDir' => [
                    Yii::getAlias('@app/controllers'),
                    Yii::getAlias('@app/dto'),
                ],
                'api_key' => null,
            ],
        ];
    }
}
