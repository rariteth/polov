<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.components
 * Класс для работы с модулями бэкенда.
 * Методы используются для построения меню групп, для построения меню отдельных групп
 */

Yii::import('backend.modules.rbac.components.AccessHelper');
Yii::import('backend.modules.brac.models');

class BMenu extends CComponent
{
  public $groupNames = array(
    'content' => ['label' => '<i class="fa fa-edit"></i> Контент', 'position' => 10],
    'seo' => ['label' => '<i class="fa fa-space-shuttle"></i> SEO', 'position' => 20],
    'settings' => ['label' => '<i class="fa fa-gears"></i> Настройки', 'position' => 30],
    'help' => ['label' => '<i class="fa fa-question"></i> Помощь', 'position' => 40],
  );

  private $groups = array();

  public $modules;

  private $submodules = array();

  /**
   * @var BController
   */
  private $controller;

  /**
   * @var BModule
   */
  public $currentModule;

  /**
   * @var string
   */
  public $currentGroup;

  private $icons = [
    // content
    'form' => 'fa-edit',
    'product' => 'fa-th',
    'banner' => 'fa-file-image-o',
    'order' => 'fa-credit-card',
    'contact' => 'fa-phone',
    'news' => 'fa-newspaper-o',
    'user' => 'fa-user',
    'textblock' => 'fa-file-text-o',
    'gallery' => 'fa-camera',
    'info' => 'fa-folder-open-o',
    'region' => 'fa-location-arrow',
    'tag' => 'fa-tags',
    'filter' => 'fa-filter',
    'review' => 'fa-comments-o',

    // settings
    'rbac' => 'fa-lock',
    'settings' => 'fa-wrench',
    'logViewer' => 'fa-file-text-o',
    'notification' => 'fa-envelope-o',

    'project' => 'fa-building-o'
    // seo - see SeoModule.php
  ];

  public $tree;

  /**
   * @throws CException
   */
  public function init()
  {
    $this->controller = Yii::app()->controller;
    $this->currentModule = $this->controller->module;

    if( $this->currentModule && !empty($this->currentModule->group) )
      $this->currentGroup = $this->currentModule->group;

    if( empty($this->currentGroup) && !empty($this->controller->currentGroup) )
      $this->currentGroup = $this->controller->currentGroup;

    $this->buildStructure(Yii::app()->getModules());
    $this->sort();
  }

  public function getGroups()
  {
    return $this->groups;
  }

  public function getModules($hideOneModule = true)
  {
    $modules = Arr::get($this->modules, $this->currentGroup, array());

    return count($modules) < 2 && $hideOneModule ? array() : $modules;
  }

  /**
   * @param bool $hideOneController - не строим подменю, если контроллер единственный
   *
   * @return array
   */
  public function getSubmodules($hideOneController = true)
  {
    return count($this->submodules) < 2 && $hideOneController ? array() : $this->submodules;
  }

  public function getTree()
  {
    return $this->tree;
  }

  /**
   * @param $module
   * @param $class
   *
   * @return false|int|string
   * @throws CHttpException
   */
  protected function findControllerInModule($class, $module)
  {
    if( $id = array_search($class, $module->controllerMap) )
      return $id;

    throw new CHttpException(500, $class.' не найден в controllerMap модуля '.$module->getName());
  }

  /**
   * @param array $filteredModules
   * @param $parent
   *
   * @return BModule[]
   * @throws CException
   * @throws ClassNotFoundException
   */
  private function getAllowedModules(array $filteredModules, $parent)
  {
    $modules = array();

    foreach($filteredModules as $moduleId => $moduleConfig)
    {
      if( $this->isNameSpaceUsed($moduleConfig['class']) )
      {
        $moduleClassName = $moduleConfig['class'];
      }
      else
      {
        Yii::import($moduleConfig['class']);
        $moduleClassName = ucfirst($moduleId).'Module';

        if( !class_exists($moduleClassName) )
        {
          throw new ClassNotFoundException($moduleClassName, $moduleConfig['class']);
        }
      }

      // Пытаемся получить модуль через приложение
      if( $module = Yii::app()->getModule($moduleId) )
      {
        $modules[$moduleId] = $module;
      }
      else
      {
        $modules[$moduleId] = new $moduleClassName($moduleId, $parent);
      }

      if( !empty($moduleConfig['modules']) )
      {
        $modules[$moduleId]->setModules($moduleConfig['modules']);
      }
    }

    return $modules;
  }

  /**
   * @param array $modules
   * @param null $parent
   *
   * @throws CException
   * @throws CHttpException
   * @throws ClassNotFoundException
   * @throws ReflectionException
   */
  private function buildStructure(array $modules, $parent = null)
  {
    $filteredModules = AccessHelper::filterModulesByAccess($modules);
    $allowedModules = $this->getAllowedModules($filteredModules, $parent);

    foreach($allowedModules as $moduleId => $module)
    {
      if( !$this->allowedModule($module) )
        continue;

      if( !$module->showInMenu )
        continue;

      $this->createSubmodulesMenu($module);

      if( $this->needCreateModulesMenu($module) )
      {
        if( $this->createGroupsMenu($module) )
        {
          if( !$this->createFakeModulesMenu($module) )
            $this->createModulesMenu($module);
        }
      }

      if( $subModules = $module->getModules() )
      {
        $this->buildStructure($subModules, $module);
      }
    }
  }

  /**
   * @param \argilla\core\module\Module $module
   *
   * @return bool
   * @throws CException
   */
  private function isModuleActive(\argilla\core\module\Module $module)
  {
    if( !$this->currentModule )
      return false;

    if( $this->currentModule->getName() == $module->getName() )
      return true;

    if( $currentModuleParents = $this->currentModule->getParents() )
    {
      if( isset($currentModuleParents[$module->getName()]) )
        return true;
    }

    if( $parents = $module->getParents() )
    {
      if( isset($parents[$this->currentModule->getName()]) )
        return true;
    }

    if( array_intersect(array_keys($currentModuleParents), array_keys($parents)) )
      return true;

    return false;
  }

  /**
   * @param \argilla\core\module\Module $module
   *
   * @return bool
   */
  private function needCreateModulesMenu(\argilla\core\module\Module $module)
  {
    return !$module->getParentModule();
  }

  /**
   * @param BModule $module
   *
   * @return bool
   * @throws CHttpException
   * @throws ReflectionException
   */
  private function createGroupsMenu($module)
  {
    if( !isset($this->groups[$module->group]) )
    {
      if( !$controllerClass = $this->getAllowedControllerClass($module) )
        return false;

      $controllerId = $this->findControllerInModule($controllerClass, $module);
      $groupName = Arr::get($this->groupNames, $module->group, []);

      $item = array(
        'label' => $groupName['label'],
        'position' => $groupName['position'],
        'url' => $module->createUrl($controllerId),
        'route' => implode('/', array($module->getName(), $controllerId)),
        'active' => $this->currentGroup == $module->group,
        'itemOptions' => array('class' => 'group-'.$module->group),
      );

      $this->groups[$module->group] = $item;

      if( !isset($this->tree[$module->group]) )
      {
        $this->tree[$module->group] = $item;
      }
      else
      {
        $this->tree[$module->group] = array_merge($this->tree[$module->group], $item);
      }
    }

    return true;
  }

  /**
   * @param $module
   *
   * @return bool
   * @throws CException
   * @throws CHttpException
   * @throws ReflectionException
   */
  private function createModulesMenu($module)
  {
    if( !$controllerClass = $this->getAllowedControllerClass($module) )
      return false;

    $controllerId = $this->findControllerInModule($controllerClass, $module);

    $item = array(
      'label' => $module->name,
      'url' => $module->createUrl($controllerId),
      'active' => $this->isModuleActive($module),
      'itemOptions' => array('class' => $module->id),
      'position' => $module->position,
      'module' => $module,
      'icon' => isset($this->icons[$module->id]) ? $this->icons[$module->id] : 'fa-book',
    );

    $this->modules[$module->group][$module->getName()] = $item;

    if( !isset($this->tree[$module->group]['items'][$module->getName()]) )
    {
      $this->tree[$module->group]['items'][$module->getName()] = $item;
    }
    else
    {
      if( !isset($this->tree[$module->group]['items'][$module->getName()]['id']) )
      {
        $this->tree[$module->group]['items'][$module->getName()] = array_merge($item, $this->tree[$module->group]['items'][$module->getName()]);
      }

      $this->tree[$module->group]['items'][$module->getName()] = array_merge($this->tree[$module->group]['items'][$module->getName()], $item);
    }
  }

  /**
   * Добавляет в меню виртуальные контроллеры модуля
   *
   * @param BModule $module
   *
   * @return bool
   * @throws CHttpException
   * @throws ReflectionException
   */
  private function createFakeModulesMenu($module)
  {
    if( $fakeMenu = $module->getMenuControllers() )
    {
      foreach($fakeMenu as $key => $menuItem)
      {
        $subMenu = Arr::cut($menuItem, 'menu', array());

        foreach($subMenu as $controllerName)
        {
          $controllerClass = $controllerName.'Controller';

          if( AccessHelper::checkAccessByNameClasses(get_class($module), $controllerClass) )
          {
            $controllerId = $this->findControllerInModule($controllerClass, $module);

            if( !isset($this->modules[$module->group][$key]) )
            {
              $this->modules[$module->group][$key] = $menuItem;
              $this->modules[$module->group][$key]['url'] = $module->createUrl($controllerId);
              $this->modules[$module->group][$key]['active'] = false;
            }

            $this->modules[$module->group][$key]['menu'][$controllerId] = $controllerName;

            if( !isset($this->tree[$module->group]['items'][$key]) )
            {
              $this->tree[$module->group]['items'][$key] = $menuItem;
            }
            else if( !isset($this->tree[$module->group]['items'][$key]['id']) )
            {
              $this->tree[$module->group]['items'][$key] = array_merge($this->modules[$module->group][$key], $this->tree[$module->group]['items'][$key]);
            }
          }
        }
      }

      if( isset($this->controller->moduleMenu) )
        $this->modules[$module->group][$this->controller->moduleMenu]['active'] = true;

      return true;
    }
  }

  /**
   * @param BModule $module
   *
   * @return void ()
   * @throws CHttpException
   * @throws ReflectionException
   */
  private function createSubmodulesMenu($module)
  {
    foreach($module->controllerMap as $id => $controllerClass)
    {
      if( !AccessHelper::checkAccessByNameClasses(get_class($module), $controllerClass) )
        continue;

      /**
       * @var BController $controller
       */
      $controller = new $controllerClass($id, null);

      if( !$controller->showInMenu )
        continue;

      if( $fakeControllers = $module->getMenuControllers() )
      {
        $moduleName = $controller->moduleMenu;
      }
      else
      {
        if( $module->getParentModule() )
        {
          $moduleName = $module->getParentModule()->id;
        }
        else
        {
          $moduleName = $module->getName();
        }
      }

      if( !isset($controller->enabled) || $controller->enabled === true )
      {
        $item = array(
          'label' => $controller->name,
          'url' => $module->createUrl($controller->id),
          'active' => $this->controller->id === $id || ucfirst($this->controller->id) === BApplication::CLASS_PREFIX.ucfirst($id),
          'position' => $controller->position,
          'itemOptions' => array('class' => $id),
        );
        $this->submodules[$id] = $item;

        $this->tree[$module->group]['items'][$moduleName]['items'][$id] = $item;
      }
    }
  }

  /**
   * @param \argilla\core\module\Module $module
   *
   * @return null|string
   * @throws CHttpException
   * @throws ReflectionException
   */
  private function getAllowedControllerClass(\argilla\core\module\Module $module)
  {
    if( $this->isNameSpaceUsed($module->defaultController) )
    {
      $defaultController = $module->defaultController;
    }
    else
    {
      if( empty($module->defaultController) )
        return null;

      $defaultController = $module->defaultController.'Controller';

      if( !class_exists($defaultController) )
        throw new CHttpException(500, 'Не удалось найти defaultController '.$defaultController);
    }

    // Проверяем видимость в меню для основного раздела
    $reflectionClass = new ReflectionClass($defaultController);
    if( !($showInMenu = Arr::get($reflectionClass->getDefaultProperties(), 'showInMenu')) )
      return null;

    if( AccessHelper::checkAccessByNameClasses(get_class($module), $defaultController) )
      return $defaultController;

    foreach($module->controllerMap as $controller)
    {
      if( AccessHelper::checkAccessByNameClasses(get_class($module), $controller) )
        return $controller;
    }

    return null;
  }

  private function sort()
  {
    $this->sortByPosition($this->groups);
    $this->sortModules($this->modules);
    $this->sortByPosition($this->submodules);

    foreach($this->tree as $firstIndex => $firstLevel)
    {
      if( empty($firstLevel['items']) )
        continue;

      foreach($firstLevel['items'] as $secondIndex => $secondLevel)
      {
        if( empty($secondLevel['items']) )
          continue;

        $this->sortByPosition($this->tree[$firstIndex]['items'][$secondIndex]['items']);
      }
    }
  }

  private function sortModules(&$modules)
  {
    if( empty($modules) )
      return;

    foreach($modules as $key => $data)
    {
      uasort($modules[$key], function ($a, $b) {
        if( !empty($a['position']) && !empty($b['position']) )
          return $a['position'] > $b['position'];
        else
          return $a['label'] > $b['label'];
      });
    }
  }

  private function sortByPosition(&$submodules)
  {
    uasort($submodules, function ($a, $b) {
      if( !isset($a['position'], $b['position']) )
        return 0;

      return $a['position'] > $b['position'];
    });
  }

  /**
   * @param BModule $module
   *
   * @return bool
   */
  private function allowedModule($module)
  {
    //return $module instanceof \argilla\core\module\Module && !empty($module->group) && $module->enabled;
    return $module instanceof BModule && !empty($module->group) && $module->enabled;
  }

  private function isNameSpaceUsed($className)
  {
    return strpos($className, "\\") !== false;
  }

}