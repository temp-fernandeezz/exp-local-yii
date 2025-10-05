<?php
return [
  'id' => 'yii2-experiencia-local-lite',
  'basePath' => dirname(__DIR__),
  'components' => [
    'request' => [
      'cookieValidationKey' => 'changeme-please',
      'parsers' => [
        'application/json' => 'yii\web\JsonParser',
      ],
    ],
    'cache' => [ 'class' => 'yii\caching\FileCache' ],
    'user' => [ 'identityClass' => 'app\models\User', 'enableAutoLogin' => true ],
    'errorHandler' => [ 'errorAction' => 'site/error' ],
    'mailer' => [ 'class' => 'yii\swiftmailer\Mailer', 'useFileTransport' => true ],
    'log' => [
      'traceLevel' => YII_DEBUG ? 3 : 0,
      'targets' => [[ 'class' => 'yii\log\FileTarget', 'levels' => ['error', 'warning'] ]],
    ],
    'db' => require __DIR__ . '/db.php',
    'urlManager' => [
      'enablePrettyUrl' => true,
      'showScriptName' => false,
      'rules' => [
        'GET,POST api/v1/events' => 'event/index',
        'POST api/v1/events/<id:\d+>/block' => 'event/block',
        'POST api/v1/banners/<id:\d+>/impression' => 'banner/impression',
        'POST api/v1/banners/<id:\d+>/click' => 'banner/click',
        ['class' => 'yii\rest\UrlRule', 'controller' => ['event','banner']],
      ],
    ],
  ],
  'params' => [],
];
