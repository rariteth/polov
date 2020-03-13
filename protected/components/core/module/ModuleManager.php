<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\module;

use argilla\core\module\interfaces\UseConsoleCommand;
use Yii, ReflectionException, ReflectionClass, BackendMenuInterface;

Yii::import('backend.components.BackendMenuInterface');

class ModuleManager
{
  public function getBackendModules()
  {
    $modules = $this->findModulesByPath(Yii::getPathOfAlias('backend'));
    $modules = array_merge($modules, $this->findModulesByConfig(require Yii::getPathOfAlias('backend.config.backend').'.php'));
    $modules = array_merge($modules, $this->findModulesByConfig(require Yii::getPathOfAlias('frontend.config.share').'.php'));

    return $modules;
  }

  public function getFrontendModules()
  {
    $modules = $this->findModulesByPath(Yii::getPathOfAlias('frontend'));
    $modules = array_merge($modules, $this->findModulesByConfig(require Yii::getPathOfAlias('frontend.config.frontend').'.php'));
    $modules = array_merge($modules, $this->findModulesByConfig(require Yii::getPathOfAlias('frontend.config.share').'.php'));

    return $modules;
  }

  public function initializeModules()
  {
    try
    {
      foreach(Yii::app()->getModules() as $moduleId => $moduleData)
      {
        @Yii::app()->getModule($moduleId);
      }
    }
    catch(\Exception $exception)
    {
    }
    catch(\Error $exception)
    {
    }
  }

  /**
   * @throws ReflectionException
   */
  public function initializeMenu()
  {
    $exceptions = ['gii'];

    foreach(Yii::app()->controllerMap as $controllerName)
    {
      $this->addMenuElementsByController($controllerName);
    }

    /** @var \argilla\core\module\Module $module */
    foreach(Yii::app()->getModules() as $moduleId => $module)
    {
      if( in_array($moduleId, $exceptions) )
        continue;

      $module = Yii::app()->getModule($moduleId);
      foreach($module->controllerMap as $controllerName)
      {
        $this->addMenuElementsByController($controllerName);
      }
    }
  }

  /**
   * @param string $basePath
   * @param bool $withModulePath
   *
   * @return array
   */
  public function findModulesByPath($basePath, $withModulePath = false)
  {
    $modulesPath = $basePath.DIRECTORY_SEPARATOR.'modules';
    $modules = [];

    foreach(glob($modulesPath.DIRECTORY_SEPARATOR.'*', GLOB_ONLYDIR) as $moduleDirectory)
    {
      if( preg_match("/\w+/", basename($moduleDirectory)) )
      {
        $moduleName = basename($moduleDirectory);

        // Пропускаем сгенерированную папку composer
        if( $moduleName == 'composer' )
          continue;

        $modules[$moduleName] = [];

        // Использует только для постраенмя rbac
        if( $withModulePath )
          $modules[$moduleName]['modulePath'] = $moduleDirectory;

        if( $submodules = $this->findModulesByPath($moduleDirectory, $withModulePath) )
        {
          $modules[$moduleName]['modules'] = $submodules;
        }
      }
    }

    return $modules;
  }

  public function findModulesByConfig($config, $exclude = [])
  {
    $modules = [];

    foreach($config as $configSectionName => $configSection)
    {
      if( $configSectionName == 'modules' )
      {
        foreach($configSection as $moduleName => $module)
        {
          if( in_array($moduleName, $exclude) )
            continue;

          $modules[$moduleName] = $module;
        }
      }
    }

    return $modules;
  }

  public function registerConsoleCommands()
  {
    //$modules = $this->findModulesByPath(Yii::getPathOfAlias('frontend'));
    //$modules = array_merge($modules, $this->findModulesByPath(Yii::getPathOfAlias('backend')));
    //$modules = array_merge($modules, $this->findModulesByConfig(require Yii::getPathOfAlias('frontend.config.share').'.php'));

    $modules = $this->findModulesByConfig(require Yii::getPathOfAlias('frontend.config.share').'.php');
    foreach($modules as $moduleId => $null)
    {
      $module = Yii::app()->getModule($moduleId);
      $module->registerConsoleCommand();
    }
  }

  /**
   * @param $controllerName
   *
   * @throws ReflectionException
   */
  private function addMenuElementsByController($controllerName)
  {
    try
    {
      $reflectionClass = new ReflectionClass($controllerName);
      if( $reflectionClass->implementsInterface(BackendMenuInterface::class) )
      {
        /**
         * @var BackendMenuInterface $controller
         */
        $controller = $reflectionClass->newInstanceWithoutConstructor();
        $controller->initMenu();
      }
    }
    catch(\Exception $exception)
    {
      
    }
  }
}