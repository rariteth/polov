<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\module;

use argilla\core\module\interfaces\UseConsoleCommand;
use ReflectionClass;
use Yii, CWebModule, FApplication;
use Utils, GlobalConfig;

Yii::import('frontend.components.FApplication');
Yii::import('share.helpers.Utils');

class Module extends CWebModule
{
  public $frontendControllerMap = [];

  public $defaultController = null;

  protected $config;

  protected function preinit()
  {
    if( Yii::app() instanceof FApplication )
      Yii::app()->controllerMap = array_merge(Yii::app()->controllerMap, $this->frontendControllerMap);

    $this->createConfig();
  }

  /**
   * @return array
   * @throws \CException
   */
  public function getParents()
  {
    $parents = array();
    if( $parent = $this->getParentModule() )
    {
      $parents = \CMap::mergeArray(array($parent->getName() => $parent), $parent->getParents($parent));
    }

    return array_reverse($parents);
  }

  public function registerConsoleCommand()
  {
    $commandRunner = method_exists(\Yii::app(), 'getCommandRunner');

    if( $this instanceof UseConsoleCommand && $commandRunner )
    {
      if( !($commands = $this->getConsoleCommandList()) )
        return;

      $app = \Yii::app();
      foreach($commands as $commandId => $command)
      {
        //to-do: Сделать проверку если консольная комманда есть, то добавить префикс
        if( isset($app->commandRunner->commands[$commandId]) )
          throw new \RuntimeException('Command '.$commandId.' already exists!');

        $app->commandRunner->commands[$commandId] = $command;
      }
    }
  }

  public function getConfig(): ModuleConfig
  {
    return $this->config;
  }

  protected function getClassName()
  {
    return static::class;
  }

  protected function createConfig()
  {
    $this->config = new ModuleConfig();
    $configName = Utils::toSnakeCase(Utils::getBaseName($this->getClassName()));
    $configPath = GlobalConfig::instance()->rootPath.'/protected/config/'.$configName.'.json';

    if( file_exists($configPath) )
      $config = file_get_contents($configPath);

    if( !isset($config) )
    {
      $defaultConfig = $this->getDefaultConfig();
      if( file_exists($defaultConfig) )
        $config = file_get_contents($defaultConfig);
    }

    if( isset($config) && !empty($config) )
      $this->config->setPropertiesFromJson($config);
  }

  protected function getDefaultConfig()
  {
    $reflector = new ReflectionClass($this->getClassName());
    $fileName = $reflector->getFileName();

    return dirname($fileName).'/default_config.json';
  }
}