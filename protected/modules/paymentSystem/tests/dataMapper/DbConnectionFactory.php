<?php

namespace argilla\modules\paymentSystem\tests\dataMapper;

class DbConnectionFactory
{
  public static function create(): \CDbConnection
  {
    $dns = 'mysql:host='.env('REMINDER_DB_HOST', env('DB_HOST')).';dbname='.env('TEST_REMINDER_DB_NAME');

    $dbConnection = \Yii::createComponent([
      'class' => 'system.db.CDbConnection',
      'connectionString' => $dns,
      'tablePrefix' => env('DB_PREFIX', 'argilla_'),
      'username' => env('REMINDER_DB_USER', env('DB_USER')),
      'password' => env('REMINDER_DB_PASS', env('DB_PASS')),
      'charset' => 'utf8',
      'schemaCachingDuration' => YII_DEBUG ? null : 3600,
      'enableProfiling' => YII_DEBUG,
      'enableParamLogging' => YII_DEBUG,
    ]);

    $dbConnection->active = true;

    return $dbConnection;
  }
}