<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class GlobalConfig
 *
 * @property string $rootPath
 * @property string $frameworkPath
 * @property string $backendPath
 * @property string $frontendPath
 * @property string $frontendConfigPath
 * @property string $backendConfigPath
 * @property string $frameworkVersion
 * @property Psr4AutoloaderClass $loader
 */
class GlobalConfig
{
  protected $rootPath;

  protected $frameworkPath;

  protected $frontendPath;

  protected $frontendConfigPath;

  protected $backendPath;

  protected $backendConfigPath;

  /**
   * @var GlobalConfig $instance
   */
  protected static $instance;

  /**
   * @var string $frameworkVersion требуемая версия фреймворка
   */
  protected $frameworkVersion;

  /** @var  Composer\Autoload\ClassLoader $loader */
  protected $loader;

  public function __construct()
  {
    $this->rootPath = realpath(__DIR__.'/../../');
    $this->frontendPath = $this->rootPath.'/protected';
    $this->frontendConfigPath = $this->rootPath.'/protected/config';
    $frameworkConfig = require_once $this->frontendConfigPath.'/framework.php';

    if( !($this->frameworkPath = realpath($this->rootPath.$frameworkConfig['frameworkPath'])) )
    {
      throw new Exception('Framework path "'.$frameworkConfig['frameworkPath'].'" wasn\'t found');
    }

    $this->frameworkVersion = $frameworkConfig['version'];
    $this->backendPath = $this->rootPath.'/backend/protected';
    $this->backendConfigPath = $this->rootPath.'/backend/protected/config';

    $this->setPsrAutoloader();
  }

  public function __get($name)
  {
    $getter = 'get'.$name;

    if( method_exists($this, $getter) )
    {
      return $this->$getter();
    }
    else if( property_exists($this, $name) )
    {
      return $this->$name;
    }

    throw new Exception('Property "'.get_class($this).'.'.$name.'" is not defined.');
  }

  /**
   * Получение конфигурации сервисов
   * @return array
   * @throws CException
   */
  public function getServiceConfig($key = null)
  {
    $configPath = $this->frontendConfigPath.'/services.php';
    if( !file_exists($configPath) )
      throw new CException('Файл конфигурации сервисов не найден');

    $config = require($configPath);
    if($key === null)
      return $config;
    if(!isset($config[$key]))
      throw new CException("Сервис {$key} не найден в файле конфигурации");
    return $config[$key];
  }

  /**
   * @return GlobalConfig
   */
  public static function instance()
  {
    if( isset(self::$instance) )
      return self::$instance;

    return self::$instance = new self;
  }

  public function getProjectName()
  {
    $frontend = require($this->frontendConfigPath.'/frontend.php');
    return strtolower(Arr::get($frontend, 'name'));
  }

  protected function setPsrAutoloader()
  {
    if(!file_exists($this->rootPath . '/vendor/autoload.php'))
      throw new Exception('Файл autoload.php не найден. Необходимо выполнить composer install');

    $this->loader = require_once($this->rootPath . '/vendor/autoload.php');
  }
}

mb_internal_encoding("UTF-8");
mb_http_output("UTF-8" );
setlocale(LC_ALL, 'ru_RU');
date_default_timezone_set('Europe/Moscow');
$globalConfig = GlobalConfig::instance();