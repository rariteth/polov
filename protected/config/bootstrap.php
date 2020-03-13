<?php
/**
 * Created by ostashev@shogo.ru (16.07.2018 16:05)
 */

mb_internal_encoding("UTF-8");
mb_http_output("UTF-8" );
date_default_timezone_set('Europe/Moscow');

//Подключаем загрузчик composer
$composerAutoload = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($composerAutoload)) {
  throw new DomainException('Загрузчик /vendor/autoload.php не найден. Установите зависимости выполнив composer install.');
}
require $composerAutoload;

//Подключаем загрузчик composer для модулей
$composerModuleAutoload = __DIR__ . '/../modules/autoload.php';
if (!file_exists($composerModuleAutoload)) {
  require $composerModuleAutoload;
}

//Подключаем конфигурацию переменных окружения
$dotEnvConf = __DIR__ . '/.env';
if (!file_exists($dotEnvConf)) {
  throw new DomainException('Отсутствует файл конфигурации /protected/config/.env');
}

$env = new \Symfony\Component\Dotenv\Dotenv();
$env->populate(['APP_PATH' => realpath(__DIR__.'/../..')]);
$env->load(__DIR__ . '/.env');

defined('YII_DEBUG') or define('YII_DEBUG', env('APP_DEBUG', false));
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', YII_DEBUG ? 3 : 0);
defined('YII_ENABLE_ERROR_HANDLER') or define('YII_ENABLE_ERROR_HANDLER', YII_DEBUG);

if( localeconv()['decimal_point'] !== '.')
  die('Необходимо проверить настройки локали! decimal_point должен быть \'.\'');

require __DIR__ . '/../../vendor/yiisoft/yii/framework/' . (YII_DEBUG ? 'yii.php' : 'yiilite.php');