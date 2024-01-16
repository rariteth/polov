<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.components
 */
/**
 * Class FController
 *
 * @property Counter[] $counters
 * @property array $copyrights
 * @property array $contacts
 * @property array|string $settings
 * @property argilla\collection\FBasket $basket
 * @property argilla\collection\FFavorite $favorite
 * @property argilla\collection\FCompare $compare
 * @property FForm $fastOrderForm
 * @property FForm $callbackForm
 * @property FForm $loginPopupForm
 * @mixin SeoBehavior
 * @mixin FControllerBehavior
 * @mixin TextBlockBehavior
 * @mixin CommonBehavior
 * @mixin UserRegistrationBehavior
 */
use argilla\modules\review\components\ReviewBehavior;

class FController extends CController
{
  public $breadcrumbs = array();
  
  public $pageArchive = false;

  /**
   * @var array $activeUrl
   */
  public $activeUrl = array();

  public $pageSize;

  public $alternativeViewPath;

  /**
   * @var bool
   */
  protected $rememberThisPage;

  /**
   * @var CanonicalUrlManager
   */
  protected $canonicalUrlManager;

  public function behaviors()
  {
    return array(
      'seo' => array('class' => 'SeoBehavior'),
      'controller' => array('class' => 'FControllerBehavior'),
      'textBlock' => array('class' => 'TextBlockBehavior'),
      'common' => array('class' => 'CommonBehavior'),
      'userRegistration' => array('class' => UserRegistrationBehavior::class),
      'reviewBehavior' => array('class' => 'frontend.modules.review.components.ReviewBehavior'),
    );
  }

  public function actions()
  {
    return array(
      'captcha' => array(
        'class' => 'FCaptchaAction',
      ),
    );
  }

  public function init()
  {
    Yii::app()->setHomeUrl($this->createAbsoluteUrl('index/index'));

    // Для прогрева кэша вееличиваем время работы скрипта
    if( Yii::app()->request->getQuery('heatUp') )
    {
      Utils::longLife(3);
    }

    if( Yii::app()->request->getQuery('opcacheReset')  )
    {
      opcache_reset();
    }

    $this->canonicalUrlManager = new CanonicalUrlManager(Yii::app()->urlManager);
  }

  public function renderOverride($view, $data = null, $return = false, $processOutput = false)
  {
    if( !empty($this->action) && file_exists($this->viewPath.'/'.$this->action->id.'/'.$view.'.php') )
    {
      $this->renderPartial($this->action->id.'/'.$view, $data, $return, $processOutput);
    }
    else if( file_exists($this->viewPath.'/'.$view.'.php') )
    {
      $this->renderPartial($view, $data, $return, $processOutput);
    }
    else
    {
      $this->renderPartial('//'.$view, $data, $return, $processOutput);
    }
  }

  /**
   * @param string $modelClass
   * @param int $id
   *
   * @return CActiveRecord
   * @throws CHttpException
   */
  public function loadModel($modelClass, $id)
  {
    $model = $modelClass::model()->findByPk($id);

    if( $model === null )
      throw new CHttpException(404, "The requested page of {$modelClass} does not exist.");

    return $model;
  }
  
  public function renderPartial($view,$data=null,$return=false,$processOutput=false,$addEvent=null)
  {
    if($addEvent)
      $this->onBeforeRender(new CEvent($this, array('data' => $data, 'view' => $view)));
    
    return parent::renderPartial($view, $data, $return, $processOutput);
  }
  
  /**
   * @param string $view
   * @param null $data
   * @param bool $return
   *
   * @return string|null
   * @throws CException
   */
  public function render($view, $data = null, $return = false)
  {
    $this->onBeforeRender(new CEvent($this, array('data' => $data, 'view' => $view)));

    if( $this->beforeRender($view) )
    {
      $output = $this->renderPartial($view, $data, true);

      if( ($layoutFile = $this->getLayoutFile($this->layout)) !== false )
      {
        $this->onBeforeRenderLayout(new CEvent($this, array('content' => $output)));
        $output = $this->renderFile($layoutFile, array('content' => $output), true);
      }

      $this->afterRender($view, $output);
      $output = $this->processOutput($output);

      if( $return )
        return $output;
      else
        echo $output;
    }

    return null;
  }

  /**
   * Пытается отрисовать view из массима $views, пока не найдет существующий шаблон
   * @param array $views
   * @param null $data
   * @param bool $return
   *
   * @return string|null
   * @throws CException
   * @throws ReflectionException
   */
  public function renderFirst(array $views =[], $data = null, $return = false)
  {
    foreach($views as $view)
    {
      if( ($viewFile = $this->getViewFile($view)) !== false )
        return $this->render($view, $data, $return);
    }

    return null;
  }

  /**
   * Пытается отрисовать view из массима $views, пока не найдет существующий шаблон
   * @param array $views
   * @param null $data
   * @param bool $return
   *
   * @return string|null
   * @throws CException
   * @throws ReflectionException
   */
  public function renderPartialFirst(array $views =[], $data = null, $return = false)
  {
    foreach($views as $view)
    {
      if( ($viewFile = $this->getViewFile($view)) !== false )
        return $this->renderPartial($view, $data, $return);
    }

    return null;
  }

  public function onBeforeRender(CEvent $event)
  {
    $this->raiseEvent('onBeforeRender', $event);
    Yii::app()->eventManager->trigger(EventManager::CONTROLLER_BEFORE_RENDER, $event);
  }

  public function onBeforeRenderLayout(CEvent $event)
  {
    $this->raiseEvent('onBeforeRenderLayout', $event);
  }

  /**
   * @return CanonicalUrlManager
   */
  public function getCanonicalUrlManager()
  {
    return $this->canonicalUrlManager;
  }

  /**
   * @param bool $cutDefaultParams
   *
   * @return string
   */
  public function getCurrentUrl($cutDefaultParams = true)
  {
    return $this->createUrl($this->getCurrentRoute(), $this->getActionParams($cutDefaultParams));
  }

  /**
   * @param bool $cutDefaultParams
   *
   * @return string
   */
  public function getCurrentAbsoluteUrl($cutDefaultParams = true)
  {
    return $this->createAbsoluteUrl($this->getCurrentRoute(), $this->getActionParams($cutDefaultParams));
  }

  /**
   * @return string
   */
  public function getCurrentRoute()
  {
    $route = $this->id.'/'.$this->action->id;

    if( $module = $this->getModule() )
      $route = '/'.$module->id.'/'.$route;

    return $route;
  }

  /**
   * @param bool $cutDefaultParams
   *
   * @return string
   */
  public function getActionUrl($cutDefaultParams = true)
  {
    return preg_replace('/\?.*/', '', $this->getCurrentUrl($cutDefaultParams));
  }

  /**
   * @param bool $cutDefaultParams
   *
   * @return array
   */
  public function getActionParams($cutDefaultParams = false)
  {
    $params = $_GET;

    if( $cutDefaultParams )
    {
      $rule = Arr::get(Yii::app()->urlManager->rules, Yii::app()->urlManager->ruleIndex);
      foreach(Arr::get($rule, 'defaultParams', array()) as $key => $value)
        unset($params[$key]);
    }

    return $params;
  }

  /**
   * @param string $route
   * @param array $params
   * @param string $ampersand
   *
   * @return string
   */
  public function createUrl($route, $params = array(), $ampersand = '&')
  {
    // Исправляем относительные роуты в модуле на абсолютные
    if( !empty($route) && $route[0] !== '/' && ($module = $this->getModule()) !== null )
      $route = '/'.$route;

    return parent::createUrl($route, $params, $ampersand);
  }

  /**
   * @param string $viewName
   *
   * @return bool|string
   * @throws ReflectionException
   */
  public function getViewFile($viewName)
  {
    if( $this->alternativeViewPath )
      return $this->resolveViewFile($viewName, $this->alternativeViewPath, Yii::app()->getViewPath());

    if( !($solve = parent::getViewFile($viewName)) )
    {
      // Ищем шаблон в модуле
      if( !($solve = $this->resolveViewFile($viewName, $this->getControllerViewPath(), $this->getControllerViewPath())) )
      {
        $solve = $this->resolveViewFile($viewName, $this->getModelControllerViewPath(), $this->getControllerViewPath());
      }
    }

    return $solve;
  }

  /**
   * @return bool|string
   * @throws ReflectionException
   */
  protected function getControllerViewPath()
  {
    // Пытаемся опрелить путь к views относительно котроллера
    $class = new ReflectionClass(get_class($this));
    $classDir = dirname($class->getFileName());
    $viewPath = realpath($classDir.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'views');

    return $viewPath;
  }

  protected function getModelControllerViewPath()
  {
    $viewPath = realpath($this->getControllerViewPath().DIRECTORY_SEPARATOR.'frontend');

    return $viewPath;
  }


  protected function beforeAction($action)
  {
    if( parent::beforeAction($action) )
    {
      Yii::app()->eventManager->trigger('controller.beforeAction');
    }

    // Регистрация мета переменных с номерами страниц
    if( $page = Arr::get($this->getActionParams(), 'page') )
    {
      $template = ' - страница ';

      Yii::app()->meta->registerVar('page', $template.$page, 'Текущая страница');
      if( $page > 1 )
        Yii::app()->meta->registerVar('pageWithoutFirst', $template.$page, 'Текущая страница без первой');
    }

    // Регистрация мета переменной населонного пункта
    if( $location = Yii::app()->location->getCurrentLocation() )
    {
      Yii::app()->meta->registerVar('city', $location->getCity(), 'Населенный пункт гео локации');
    }

    return true;
  }

  /**
   * @param CAction $action
   *
   * @return void
   */
  protected function afterAction($action)
  {
    if( Yii::app()->urlManager->shouldRememberReturnUrl() )
    {
      Yii::app()->user->setReturnUrl($this->getCurrentUrl());
    }

    parent::afterAction($action);
  }
}
