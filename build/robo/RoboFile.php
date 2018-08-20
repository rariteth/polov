<?php


class RoboFile extends \Robo\Tasks
{
  /** @var string  */
  private $rootDir;

  public function __construct()
  {
    $this->rootDir = dirname(__DIR__, 2);
    $env = new \Symfony\Component\Dotenv\Dotenv();
    $env->load($this->rootDir . '/protected/config/.env');
  }

  /**
   * Очистить кэш приложения
   *
   * @param array $args
   * @option $env Обновить время модификации .env файла
   */
  public function cacheClear($args = ['env|e' => false])
  {
    $this->_exec($this->rootDir . '/protected/yiic cache clear');

    if ($args['env'] || $this->ask('Обновить время модификации .env файла? (y/n)') === 'y') {
      $this->_touch($this->rootDir . '/protected/config/.env');
    }
  }

  /**
   * Создание автоматического дампа базы данных. Параметры по умолчанию из .env файла можно переопределить в аргументах.
   * @param array $opts
   * @option host Хост сервера mysql
   * @option port Порт сервера mysql
   * @option username Пользователь базы данных MySql
   * @option password Пароль
   * @option database Название базы данных
   * @option file Абсолютный путь куда будет сохранен дамп базы
   */
  public function dbDump($opts = ['host' => null, 'port' => null, 'username' => null, 'password' => null, 'database' => null, 'file' => null])
  {
    $database = $opts['database'] ?? env('DB_NAME');
    $file = $opts['file'] ?? $this->rootDir . '/.sql/' . $database . '.sql';
    $config = [
      $opts['host'] ?? env('DB_HOST'),
      $opts['port'] ?? 3306,
      $opts['username'] ?? env('DB_USER'),
      $opts['password'] ?? env('DB_PASS'),
      $database,
      $file,
    ];
    $this->dump($config);
  }



  /**
   * Автоматическое восстановление дампа базы данных. Параметры по умолчанию из .env файла можно переопределить в аргументах.
   * @param array $opts
   * @option host Хост сервера mysql
   * @option port Порт сервера mysql
   * @option username Пользователь базы данных MySql
   * @option password Пароль
   * @option database Название базы данных
   * @option file Абсолютный путь где располагается дамп
   */
  public function dbRestore($opts = ['host' => null, 'port' => null, 'username' => null, 'password' => null, 'database' => null, 'file' => null])
  {
    $database = $opts['database'] ?? env('DB_NAME');
    $file = $opts['file'] ?? $this->rootDir . '/.sql/' . $database . '.sql';
    $config = [
      $opts['host'] ?? env('DB_HOST'),
      $opts['port'] ?? 3306,
      $opts['username'] ?? env('DB_USER'),
      $opts['password'] ?? env('DB_PASS'),
      $database,
      $file,
    ];
    $this->restore($config);
  }

  /**
   * Интерактивное создание дампа базы данных.
   */
  public function dbDumpInteractive()
  {
    $config = $this->getDbConfig(true);
    $this->dump($config);
  }

  private function getDbConfig($interactive = true): array
  {
    $host = $interactive ? $this->askDefault('Хост базы данных:', env('DB_HOST')) : env('DB_HOST');
    $port = $interactive ? $this->askDefault('Порт базы данных:', 3306) : 3306;
    $user = $interactive ? $this->askDefault('Пользователь базы данных:', env('DB_USER')) : env('DB_USER');
    $password = $interactive ? $this->askDefault('Пароль базы данных:', env('DB_PASS')) :  env('DB_PASS');
    $database = $interactive ? $this->askDefault('База данных: ', env('DB_NAME')) : env('DB_NAME');

    $defaultFile = $this->rootDir . '/.sql/' . $database . '.sql';
    $file = $interactive ? $this->askDefault('Сохранить как: ', $defaultFile) : $defaultFile;

    return [$host, $port, $user, $password, $database, $file];
  }

  private function restore(array $options): \Robo\Result
  {
    $command = sprintf('mysql --host=%s --port=%s --user=%s --password=%s %s < %s', ...$options);
    return $this->_exec($command);
  }

  private function dump(array $options): \Robo\Result
  {
    $command = sprintf('mysqldump --host=%s --port=%s --user=%s --password=%s %s > %s', ...$options);
    return $this->_exec($command);
  }
}