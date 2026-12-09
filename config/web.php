<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

return [
    'id' => 'attendance-tracker',
    'name' => 'Attendance Tracker',
    'basePath' => dirname(__DIR__),
    'language' => 'ru-RU',
    'timeZone' => 'Asia/Yekaterinburg',
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => getenv('COOKIE_VALIDATION_KEY')
                ?: 'replace-this-with-a-random-secret-key-before-production',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
            'loginUrl' => ['/site/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                'site/login' => 'site/login',
                'site/signup' => 'site/signup',
                'employee/dashboard' => 'employee/dashboard',
                'employee/create' => 'employee/create',
                'employee/update/<id:\d+>' => 'employee/update',
                'employee/delete/<id:\d+>' => 'employee/delete',
                'admin/dashboard' => 'admin/dashboard',
                'admin/records' => 'admin/records',
                'admin/view/<id:\d+>' => 'admin/view',
                'admin/approve/<id:\d+>' => 'admin/approve',
                'admin/reject/<id:\d+>' => 'admin/reject',
                'admin/update/<id:\d+>' => 'admin/update',
                'admin/delete/<id:\d+>' => 'admin/delete',
            ],
        ],
    ],
    'params' => $params,
];
