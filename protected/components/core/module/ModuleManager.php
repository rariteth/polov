<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\module;

use Yii, ReflectionException, ReflectionClass, BackendMenuInterface;
Yii::import('backend.components.BackendMenuInterface');

class ModuleManager
{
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
        $modules[$moduleName] = ['autoloaded' => true];

        // Использует только для постраенмя rbac
        if( $withModulePath )
          $modules[$moduleName]['modulePath'] = $moduleDirectory;

        if( $submodules = $this->findModulesByPath($moduleDirectory) )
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
          $modules[$moduleName]['autoloaded'] = true;
        }
      }
    }

    return $modules;
  }

  /**
   * @throws ReflectionException
   */
  public function initializationMenu()
  {
    $exceptions = ['gii'];

    foreach(Yii::app()->controllerMap as $controllerName)
    {
      $this->addMenuElementsByController($controllerName);
    }

    /** @var \BModule $module */
    foreach(Yii::app()->getModules() as $moduleId => $module)
    {
      if( in_array($moduleId, $exceptions) || !$module['autoloaded'] )
        continue;

      $module = Yii::app()->getModule($moduleId);
      foreach($module->controllerMap as $controllerName)
      {
        $this->addMenuElementsByController($controllerName);
      }
    }
  }

  /**
   * @param $controllerName
   *
   * @throws ReflectionException
   */
  private function addMenuElementsByController($controllerName)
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
}