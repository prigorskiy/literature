<?php

$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'literature-api-' . (getenv('APP_ID') ?: 'prod'),
    'basePath' => dirname(__DIR__),
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
    ],
    'components' => [
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
            'enableSession' => false,
        ],
        'container' => [
            'class' => 'yii\di\Container',
            'definitions' => [
                'app\services\AuthorService' => [
                    'class' => 'app\services\AuthorService',
                ],
                'app\services\BookService' => [
                    'class' => 'app\services\BookService',
                ],
            ],
            'singletons' => [],
        ],
        'request' => [
            'cookieValidationKey' => getenv('COOKIE_VALIDATION_KEY') ?:
                'fallback-' . hash('sha256', __DIR__ . microtime()),
            'enableCsrfValidation' => false,
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'response' => [
            'formatters' => [
                'json' => [
                    'class' => 'yii\web\JsonResponseFormatter',
                    'prettyPrint' => false,
                    'encodeOptions' => JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
                ],
            ],
        ],
        'db' => $db,
        'cache' => [
            'class' => 'yii\caching\FileCache',
            'cachePath' => '@runtime/cache',
            'directoryLevel' => 2,
            'gcProbability' => 1000,
        ],
        'log' => [
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error'],
                    'exportInterval' => 100,
                    'except' => [
                        'yii\web\HttpException:404',
                        'yii\web\HttpException:403',
                    ],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'swagger' => 'swagger/index',
                'swagger/json' => 'swagger/json',
                ['class' => 'yii\rest\UrlRule', 'controller' => 'book'],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'author'],
            ],
        ],
    ],
    'params' => [
        'apiVersion' => '1.0.0',
        'environment' => getenv('APP_ENV') ?: 'production',
    ],
];

defined('YII_DEBUG') or define('YII_DEBUG', false);
defined('YII_ENV') or define('YII_ENV', 'prod');

return $config;
