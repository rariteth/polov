<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.components
 */

/**
 * Class BApplication
 *
 * @property BackendMenuComponent $menu
 * @property BBreadcrumbsManager $breadcrumbs
 * @property \backend\components\alert\Alert $alert
 * @method \argilla\core\module\Module getModule()
 */
class BApplication extends CWebApplication
{
  const CLASS_PREFIX = 'B';

  protected $_runner;

  /**
   * Удаление префикса класса
   *
   * @param string $className
   *
   * @return string mixed
   */
  public static function cutClassPrefix($className)
  {
    return preg_replace('/^'.self::CLASS_PREFIX.'([A-Z])(.*)/', '$1$2', $className);
  }

  /**
   * Получение id контроллера из BModule::$controllerMap
   * если он не находится, то возвращается обычный ID контроллера
   * @return string
   */
  public static function getMappedControllerId()
  {
    $controllerMap = Yii::app()->controller->module->controllerMap;
    $controllerClass = get_class(Yii::app()->controller);
    $mappedId = array_search($controllerClass, $controllerMap);

    return $mappedId ? : Yii::app()->controller->id;
  }

  public function getFrontendRoot()
  {
    return GlobalConfig::instance()->rootPath.'/';
  }

  public function getFrontendUrl()
  {
    return $this->request->getHostInfo().'/';
  }

  public function registerAjaxUpdateError()
  {
    Yii::app()->clientScript->registerScript('ajaxUpdateError', '
      function ajaxUpdateError(xhr, err)
      {
        if( xhr.status === 0 && xhr.readyState === 0 )
        {
          console.log("Ajax request aborted");
          return;
        }

        if( xhr.status === 401 )
          assigner.open(
            "'.Yii::app()->controller->createUrl("/base/index", array('popup' => true)).'",
            {width : "800", height : "400", left : "50%", top : "50%", marginTop : "-250px", marginLeft: "-400px"}
          );
        else
        {
          if( !err )
          {
            if( xhr.status && !/^\s*$/.test(xhr.status) )
              err = "Error " + xhr.status;
            else
            {
              err = "Error";
            }

            if( xhr.responseText && !/^\s*$/.test(xhr.responseText) )
              err = err + ": " + xhr.responseText;
          }

          alert(err);
        }
      }', CClientScript::POS_HEAD);
  }

  /**
   * @throws ReflectionException
   */
  protected function init()
  {

    $this->params->project = preg_replace("/^www./", '', Yii::app()->request->serverName);

    $clientScript = Yii::app()->getClientScript();
    $clientScript->registerScriptFile(Yii::app()->request->baseUrl.'/js/adminlte/bootstrap.min.js', SClientScript::POS_HEAD);
    $clientScript->registerScriptFile(Yii::app()->request->baseUrl.'/js/adminlte/adminlte.min.js', SClientScript::POS_HEAD);
    $clientScript->registerScriptFile(Yii::app()->request->baseUrl.'/js/adminlte/chart.js', SClientScript::POS_HEAD);
    $clientScript->registerScriptFile(Yii::app()->request->baseUrl.'/js/vue/vue_2_6_12.js', SClientScript::POS_HEAD);
    if( env('APP_DEBUG') )
      $clientScript->registerScript('VUE_DEBUG', "Vue.config.devtools = true");
    $moduleManager = new argilla\core\module\ModuleManager();
    $this->setModules($moduleManager->getBackendModules());
    $moduleManager->initializeMenu();


    $this->setCommandRunner();

    parent::init();
  }

  protected function setCommandRunner()
  {
    if( is_null($this->_runner) )
    {
      $this->_runner = new CConsoleCommandRunner;
      $config = require GlobalConfig::instance()->frontendPath.'/config/console.php';
      $this->_runner->commands = $config['commandMap'];
      $this->_runner->addCommands(GlobalConfig::instance()->frontendPath.DIRECTORY_SEPARATOR.'commands');
      $moduleManager = new \argilla\core\module\ModuleManager();
      $moduleManager->registerConsoleCommands();
    }
  }

  public function getCommandRunner()
  {
    return $this->_runner;
  }
}