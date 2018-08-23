<?php
/**
 * Created by ostashev@shogo.ru (16.07.2018 16:05)
 */

mb_internal_encoding("UTF-8");
mb_http_output("UTF-8" );
setlocale(LC_ALL, "ru_RU.utf8", "ru_RU", "russian");
setlocale(LC_NUMERIC, "en_US.UTF-8", "en_US");

/*setlocale(LC_TIME, 'ru_RU');
setlocale(LC_TIME, 'en_US.UTF-8');
setlocale(LC_COLLATE, 'ru_RU');
setlocale(LC_CTYPE, 'ru_RU');
setlocale(LC_MONETARY, 'ru_RU');
setlocale(LC_NUMERIC, 'en_EN');
setlocale(LC_NUMERIC, 'en_US.UTF-8');

LC_COLLATE - функции сравнения строк, см. strcoll()
LC_CTYPE - функции преобразования и классификации строк, например strtoupper()
LC_MONETARY - для функции localeconv()
LC_NUMERIC - задает символ десятичного разделения (см. также localeconv())
LC_TIME - форматирование даты/времени функцией strftime()
LC_MESSAGES - для системных сообщений (доступна, если PHP был скомпилирован с поддержкой libintl)*/

date_default_timezone_set('Europe/Moscow');


//Подключаем загрузчик composer
$composerAutoload = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($composerAutoload)) {
  throw new DomainException('Загрузчик /vendor/autoload.php не найден. Установите зависимости выполнив composer install.');
}
require  $composerAutoload;

//Подключаем конфигурацию переменных окружения
$dotEnvConf = __DIR__ . '/.env';
if (!file_exists($dotEnvConf)) {
  throw new DomainException('Отсутствует файл конфигурации /protected/config/.env');
}
$env = new \Symfony\Component\Dotenv\Dotenv();
$env->load(__DIR__ . '/.env');

defined('YII_DEBUG') or define('YII_DEBUG', env('APP_DEBUG', false));
defined('YII_TRACE_LEVEL') or define('YII_TRACE_LEVEL', YII_DEBUG ? 3 : 0);
defined('YII_ENABLE_ERROR_HANDLER') or define('YII_ENABLE_ERROR_HANDLER', YII_DEBUG);

require __DIR__ . '/../../vendor/yiisoft/yii/framework/' . (YII_DEBUG ? 'yii.php' : 'yiilite.php');