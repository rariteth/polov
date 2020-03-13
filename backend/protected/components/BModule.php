<?php
/**
 * Base class for all backend`s modules
 *
 * @author Sergey Glagolev <glagolev@shogo.ru>, Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.components
 */
Yii::import('backend.components.BApplication');

class BModule extends \argilla\core\module\Module
{
  public $showInMenu = true;

  public $group = 'content';

  public $name = '[Не задано]';

  public $position;

  public $enabled = true;

  public $defaultUploadDir = 'f/';

  public $thumbsSettings = [];

  /**
   * Подкаталоги модуля для загрузки
   *
   * @var array
   */
  public $defaultDirectoriesToImport = array(
    'controllers',
    'models',
    'components',
    'exceptions',
    'modules',
    'behaviors',
    '*'
  );

  protected function preinit()
  {
    // не используем в FApplication
    if( !(Yii::app() instanceof FApplication) )
      $this->loadControllerMap();

    parent::preinit();
  }

  /**
   * @throws CException
   */
  public function init()
  {
    // не используем в FApplication
    if( !(Yii::app() instanceof FApplication) )
    {
      $import = CMap::mergeArray($this->getAutomaticImport(), $this->loadExtraDirectoriesToImport());
      $this->setImport($import);
    }

    parent::init();
  }

  /**
   * @param CController $controller
   * @param CAction $action
   *
   * @return bool
   * @throws CHttpException
   */
  public function beforeControllerAction($controller, $action)
  {
    if( !$this->enabled || in_array(get_class($controller), $this->frontendControllerMap))
      throw new CHttpException(404, 'The requested page does not exist.');

    return parent::beforeControllerAction($controller, $action);
  }

  public function getUploadPath()
  {
    return GlobalConfig::instance()->rootPath.'/'.$this->defaultUploadDir.$this->id.'/';
  }

  public function getUploadUrl()
  {
    return Yii::app()->getFrontendUrl().$this->defaultUploadDir.$this->id.'/';
  }

  /**
   * Возвращаем значения миниатюр для изображений
   * Массив сортируем по убыванию, последним элементом должна быть самая маленькая миниатюра.
   * Если в массиве присутствует ключ origin, то оригинальное изображение пережимается до указанных
   * по этому ключу размеров.
   *
   * Пример:
   * array(
   *   'info' => array(
   *     'pre' => array(
   *       164, // ширина
   *       164, // высота
   *       'crop' => true, // обрезать края
   *       'jpegQuality' => 97 // качество
   *     ),
   *   )
   * );
   *
   *
   * @return array
   */
  public function getThumbsSettings()
  {
    return $this->thumbsSettings;
  }

  public function getWatermarkSettings()
  {
    return array();
  }

  public function createUrl($route, $params=array(), $ampersand='&')
  {
    $parents = CMap::mergeArray(array_keys($this->getParents()), array($this->id));
    $route = implode('/', CMap::mergeArray($parents, array($route)));

    return Yii::app()->createUrl($route, $params, $ampersand);
  }

  /**
   * Возвращает массив контроллеров, которые нужно отображать в меню
   *
   * @return array
   */
  public function getMenuControllers()
  {
    return array();
  }

  /**
   * Загрузка всех контроллеров из модуля в controllerMap
   */
  protected function loadControllerMap()
  {
    if( $this->controllerMap !== [] )
      return;

    if( file_exists($this->getControllerPath()) )
    {
      foreach( CFileHelper::findFiles($this->getControllerPath(), array('fileTypes' => array('php'))) as $controllerFilePath )
      {
        $controllerName = str_replace('.php', '', basename($controllerFilePath));
        $controllerRoute = $this->getControllerRoute($controllerName);

        if( $this->isFrontendController($controllerName) )
          continue;

        $controllerClass = !empty($this->controllerNamespace) ? $this->controllerNamespace.'\\'.$controllerName : $controllerName;

        if( empty($this->controllerMap[$controllerRoute]) )
          $this->controllerMap[$controllerRoute] = $controllerClass;
      }
    }
    else
      Yii::log('Невозможно загрузить директорию контроллеров '.get_class($this).' по пути '.$this->getControllerPath());
  }

  protected function isFrontendController($controllerName)
  {
    $filteredFrontendControllerMap = array_filter($this->frontendControllerMap, function ($frontendController) use ($controllerName) {
      return basename(str_replace('\\', '/', $frontendController)) == $controllerName;
    });

    return !empty($filteredFrontendControllerMap);
  }

  /**
   * Получение route контроллера для controllerMap
   *
   * @param string controller
   *
   * @return string
   */
  protected function getControllerRoute($controller)
  {
    return lcfirst(str_replace('Controller', '', BApplication::cutClassPrefix($controller)));
  }

  /**
   * Получение синонимов для автоматического импорта модуля
   *
   * @return array
   */
  protected function getAutomaticImport()
  {
    $import = array();

    foreach($this->defaultDirectoriesToImport as $directory)
    {
      $import[] = "{$this->id}.{$directory}.*";
    }

    return $import;
  }

  /**
   * Загрузка дополнительный директорий для импорта
   * Синоним пути должен быть полным (backend.modules.somemodule.models.*)
   *
   * @return array
   * @throws CException
   */
  final protected function loadExtraDirectoriesToImport()
  {
    $import = array();

    foreach( $this->getExtraDirectoriesToImport() as $directory )
    {
      if( !preg_match('/backend/', $directory) )
        throw new CException('Неверный формат импорта для '.$directory.' в '.get_class($this));

      $import[] = $directory;
    }

    return $import;
  }

  /**
   * Получение дополнительных поддиректорий для импорта в модуле
   *
   * @return array
   */
  protected function getExtraDirectoriesToImport()
  {
    return array();
  }
}