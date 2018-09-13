<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ModuleManager
{
  /**
   * @param string $basePath
   *
   * @return array
   */
  public function findModulesByPath($basePath)
  {
    $modulesPath = $basePath.DIRECTORY_SEPARATOR.'modules';
    $modules = array();

    foreach(glob($modulesPath.DIRECTORY_SEPARATOR.'*', GLOB_ONLYDIR) as $moduleDirectory)
    {
      if( preg_match("/\w+/", basename($moduleDirectory)) )
      {
        $moduleName = basename($moduleDirectory);
        $modules[$moduleName] = array('autoloaded' => true);

        if( $submodules = $this->findModulesByPath($moduleDirectory) )
          $modules[$moduleName]['modules'] = $submodules;
      }
    }

    return $modules;
  }

  /**
   * @throws ReflectionException
   */
  public function initializationMenu()
  {
    foreach(Yii::app()->controllerMap as $item)
    {
      $reflectionClass = new ReflectionClass($item);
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
}