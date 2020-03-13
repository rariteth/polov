<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>, Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.commands
 */

use \argilla\core\module\ModuleManager;

Yii::import('backend.components.*');
Yii::import('backend.components.interfaces.*');
Yii::import('backend.components.auth.*');
Yii::import('backend.components.db.*');
Yii::import('backend.controllers.*');
Yii::import('share.helpers.Arr');
Yii::import('frontend.components.FController');

class RbacCommand extends CConsoleCommand
{
  public $excludeTasks = array(
    'help:help'
  );

  /**
   * username администратора
   * @var string
   */
  protected $username;

  /**
   * Пароль для администратора
   * @var string
   */
  protected $password;

  /**
   * Массив названий модулей
   * @var array
   */
  protected $modules = array();

  /**
   * Массив массивов, содержащих, название и имена задач
   * @var array
   */
  protected $names = array();

  /**
   * @var CDbAuthManager
   */
  protected $authManager;

  /**
   * Администратор
   * @var User
   */
  protected $user;

  /**
   * @var CAuthItem
   */
  protected $root;

  /**
   * Системное имя для роли администратора
   * @var string
   */
  protected $roleSystemName = 'admin';

  /**
   * @var ModuleManager
   */
  protected $moduleManager;

  public function init()
  {
    $this->moduleManager = new ModuleManager();
  }

  /**
   * @param string $username
   * @param string $password
   */
  public function actionBuild($username = 'admin', $password = '123')
  {
    $this->username = $username;
    $this->password = $password;

    echo "-------------------------------------------------------------".PHP_EOL;
    $modules = $this->moduleManager->findModulesByPath(Yii::getPathOfAlias('backend'), true);
    $modules = array_merge($modules, $this->moduleManager->findModulesByConfig(require Yii::getPathOfAlias('backend.config.backend').'.php', ['gii']));
    $modules = array_merge($modules, $this->moduleManager->findModulesByConfig(require Yii::getPathOfAlias('frontend.config.share').'.php'));
    $this->loadModules($modules);
    echo "-------------------------------------------------------------".PHP_EOL;
    $this->getNames();
    $this->createUser();
    echo "-------------------------------------------------------------".PHP_EOL;
    $this->createRecords();
    echo "-------------------------------------------------------------".PHP_EOL;
  }

  /**
   * Удаление все информации RBAC
   */
  public function actionClear()
  {
    try
    {
      Yii::import('backend.components.*');
      Yii::import('backend.modules.rbac.models.*');

      BUser::model()->deleteAll();
      BRbacTask::model()->deleteAll();

      $db = new CDbCommand(Yii::app()->db);
      $db->delete($this->getAuthManager()->itemChildTable);
      $db->delete($this->getAuthManager()->assignmentTable);

      echo "Выполнено".PHP_EOL;
    }
    catch(Exception $e)
    {
      echo $e->getMessage().PHP_EOL;
    }
  }

  public function actionReset($username = 'admin', $password = '123')
  {
    $this->actionClear();
    $this->actionBuild($username, $password);
  }

  protected function loadModules($modules)
  {
    foreach($modules as $moduleName => $module)
    {
      $this->loadModule($module);
      if( !empty($module['modules']) )
        $this->loadModules($module['modules']);
    }
  }

  protected function loadModule($module)
  {
    if( $modulePath = Arr::get($module, 'modulePath') )
    {
      $moduleName = basename($modulePath);
      Yii::setPathOfAlias($moduleName, $modulePath);
      $moduleClass = ucfirst($moduleName).'Module';
      Yii::import($moduleName.'.'.$moduleClass);

      if( class_exists($moduleClass) === false )
      {
        echo "Модуль не найден: $moduleName\n";
        return;
      }

    }
    else if( $moduleClass = Arr::get($module, 'class') )
    {
      $moduleName = lcfirst(str_replace('Module', '', basename(str_replace('\\', '/', $moduleClass))));
    }

    if( class_exists($moduleClass) !== false )
    {
      if( preg_match_all('/modules\/(\w+)/', $modulePath, $matches) )
        $moduleLabel = implode(':', $matches[1]);
      else
        $moduleLabel = $moduleName;

      /**
       * @var \argilla\core\module\Module $module
       */
      $module = new $moduleClass($moduleName, null);

      if( !isset($module->enabled) || !$module->enabled )
        echo "Модуль $moduleLabel отключен\n";

      if( empty($module->controllerMap) )
        return;

      echo "Найден модуль: $moduleLabel\n";

      $this->modules[$moduleName] = $module;
    }
  }

  /**
   * Создание названий и имен задач
   */
  protected function getNames()
  {
    foreach($this->modules as $moduleName => $module)
    {
      foreach($module->controllerMap as $id => $controller)
      {
        $class = new ReflectionClass($controller);
        $parent = $class->getParentClass();

        if( $parent && $parent->name == 'FController' )
          continue;

        $properties = $class->getDefaultProperties();

        $this->names[] = [
          'name' => $moduleName.':'.$id,
          'title' => $module->name.' - '.$properties['name'],
          'enabled' => $properties['enabled']
        ];
      }
    }

    $this->names[] = [
      'name' => 'fileUploader',
      'title' => 'Загрузка файлов',
      'enabled' => true
    ];
  }

  /**
   * Создание задач RBAC
   */
  protected function createRecords()
  {
    Yii::import('backend.modules.rbac.models.*');

    $this->assignRoot();

    foreach($this->names as $name)
    {
      if( in_array($name['name'], $this->excludeTasks) )
        continue;

      $task = new BRbacTask();
      $task->name = $name['name'];
      $task->title = $name['title'];
      $task->type = CAuthItem::TYPE_TASK;

      if( !$name['enabled'] )
      {
        echo "$task->name отключено ".PHP_EOL;
        continue;
      }

      try
      {
        $task->save();
        $this->getAuthManager()->addItemChild($this->root->name, $task->name);
        echo "$task->title ($task->name) успешно создано".PHP_EOL;
      }
      catch(Exception $e)
      {
        echo "$task->name уже создано".PHP_EOL;
      }
    }
  }

  /**
   * @return CDbAuthManager
   */
  protected function getAuthManager()
  {
    if( empty($this->authManager) )
      $this->initAuthManager();

    return $this->authManager;
  }

  /**
   * Инициализация CDbAuthManager
   */
  protected function initAuthManager()
  {
    $this->authManager = new CDbAuthManager();
    $this->authManager->itemTable = '{{auth_item}}';
    $this->authManager->itemChildTable = '{{auth_item_child}}';
    $this->authManager->assignmentTable = '{{auth_assignment}}';
    $this->authManager->init();
  }

  /**
   * Создание учетной записи администратора
   */
  protected function createUser()
  {
    Yii::import('backend.modules.rbac.models.*');
    BUser::model()->deleteAllByAttributes(array('username' => $this->username, 'password' => ''));

    $criteria = new CDbCriteria();
    $criteria->compare('username', $this->username);
    $this->user = BUser::model()->find($criteria);

    if( $this->user === null )
    {
      $this->user = new BUser();
      $this->user->username = $this->username;
      $this->user->setNewPassword($this->password);
      $this->user->save();
      echo "Создан пользователь ".$this->username." с паролем ".$this->password.PHP_EOL;
    }
    else
      echo "Пользователь ".$this->username." уже существует".PHP_EOL;
  }

  /**
   * Создание прав для администратора
   * @return void
   */
  protected function assignRoot()
  {
    $title = 'Администратор';

    $criteria = new CDbCriteria();
    $criteria->compare('title', $title);
    $criteria->compare('type', CAuthItem::TYPE_ROLE);
    $criteria->compare('name', $this->roleSystemName);

    $this->root = BRbacRole::model()->find($criteria);

    if( empty($this->root) )
    {
      $this->root = new BRbacRole();
      $this->root->name = $this->roleSystemName;
      $this->root->title = $title;
      $this->root->type = CAuthItem::TYPE_ROLE;
      $this->root->save();
    }
    else
      $this->root = clone $this->root;

    try
    {
      if( !$this->getAuthManager()->isAssigned($this->root->name, $this->user->id) )
        $this->getAuthManager()->assign($this->root->name, $this->user->id);
    }
    catch(Exception $e)
    {
    }
  }
}