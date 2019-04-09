<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.BFilter');

/**
 * Class BController
 * @property \argilla\core\module\Module $module
 * @mixin TextBlockBehavior
 * @mixin CommonBehavior
 */
abstract class BController extends CController
{
  public $enabled = true;

  public $position = 0;

  public $name = '[Не задано]';

  public $layout = '//layouts/column1';

  /**
   * @var array
   */
  public $breadcrumbs = array();

  public $modelClass = 'BActiveRecord';

  public $popup = false;

  public $moduleMenu;

  public $showInMenu = true;

  public function behaviors()
  {
    return array(
      'textBlock' => array('class' => 'TextBlockBehavior'),
      'common' => array('class' => 'CommonBehavior'),
    );
  }

  /**
   * @return bool|string
   * @throws ReflectionException
   */
  public function getViewPath()
  {
    if( !($module = $this->getModule()) )
      $module = Yii::app();

    if( !($viewPath = $this->getControllerViewPath()) )
      $viewPath = $module->getViewPath();

    $mappedId = array_search(get_class($this), $module->controllerMap);
    $id = $mappedId ? $mappedId : $this->getId();

    $submoduleViewPath = $viewPath.DIRECTORY_SEPARATOR.$id;

    return file_exists($submoduleViewPath) ? $submoduleViewPath : $viewPath;
  }

  public function filters()
  {
    return array(
      'postOnly + delete',
    );
  }

  /**
   * @param CAction $action
   *
   * @return bool
   * @throws BTestRedirectException
   * @throws CHttpException
   */
  public function beforeAction($action)
  {
    //$this->checkAccess($action);

    if( in_array($action->id, array('index')) && Yii::app()->request->getQuery('popup', 'false') === 'false' )
    {
      $url = Yii::app()->request->url;
      Yii::app()->user->setState($this->uniqueId, $url);
    }

    if( Yii::app()->request->getQuery('popup', false) )
    {
      $this->popup = true;
      $this->layout = '//layouts/popup';
    }

    Yii::app()->registerAjaxUpdateError();
    $this->doRedirectAfterTimeout();

    return parent::beforeAction($action);
  }

  public function getBackUrl()
  {
    $url = Yii::app()->user->getState($this->uniqueId);
    if( !$url )
      $url = Yii::app()->createUrl($this->module->id.'/'.$this->id);

    return Utils::cutQueryParams($url, array('ajax'));
  }

  public function actions()
  {
    return array(
      'delete' => 'BDefaultActionDelete',
      'deleteRelated' => 'BRelatedActionDelete',
      'association' => 'BSaveAssociationAction',
      'switch' => 'ext.jtogglecolumn.SwitchAction',
      'toggle' => 'ext.jtogglecolumn.ToggleAction',
      'onflyedit' => 'ext.onflyedit.OnFlyEditAction',
      'upload' => 'upload.actions.UploadAction',
      'directory' => 'backend.modules.directory.actions.DirectoryAction',
    );
  }

  /**
   * Делаем редирект.
   * Если приложение запущено с тестовым конфигом, то бросаем эксепшн
   *
   * @param mixed $url
   * @param bool $terminate
   * @param integer $statusCode
   *
   * @throws BTestRedirectException
   */
  public function redirect($url, $terminate = true, $statusCode = 302)
  {
    if( Yii::app()->params['mode'] === 'test' )
    {
      throw new BTestRedirectException(200, 'Location: '.$url, $statusCode);
    }
    else
    {
      parent::redirect($url, $terminate, $statusCode);
    }
  }

  public function redirectAfterTimeout($url, $timeOutMilliseconds = 1000, $terminate = true, $statusCode = 302)
  {
    $this->redirect($url.'?reloadAfterTimeout='.intval($timeOutMilliseconds), $terminate = true, $statusCode = 302);
  }

  /**
   * @param string $view
   * @param null $data
   * @param bool $return
   *
   * @return string|void
   */
  public function render($view, $data = null, $return = false)
  {
    if( Yii::app()->params['mode'] === 'test' )
    {
      Yii::app()->user->setFlash('render', $data);
    }
    else
    {
      parent::render($view, $data, $return);
    }
  }

  /**
   * @param $id
   * @param string $modelClass
   *
   * @return mixed
   * @throws CHttpException
   */
  public function loadModel($id, $modelClass = null)
  {
    $class = $modelClass ? $modelClass : $this->modelClass;
    $model = $class::model()->findByPk($id);

    if( $model === null )
      throw new CHttpException(404, 'The requested page does not exist.');

    return $model;
  }

  public function actionIndex()
  {
    $model = $this->createFilterModel();

    $this->render('index', array(
      'model' => $model,
      'dataProvider' => $model->search(),
    ));
  }

  public function actionCreate()
  {
    $model = new $this->modelClass;
    $model->attributes = Yii::app()->request->getQuery(CHtml::modelName(get_class($model)));
    $this->actionSave($model);
  }

  /**
   * @param $id
   */
  public function actionUpdate($id)
  {
    $this->actionSave($this->loadModel($id));
  }

  public function isUpdate()
  {
    return $this->action->id == 'update' ? true : false;
  }

  /**
   * Стандартный автокомплит для моделей
   * $_GET['model'] - название модели для поиска
   * $_GET['field'] - поле для поиска
   * $_GET['q']     - значение
   * @return void
   */
  public function actionAutocomplete()
  {
    if( !Yii::app()->request->isAjaxRequest )
      return;

    $modelClass = Yii::app()->request->getParam('model');
    $field = Yii::app()->request->getParam('field');

    // для CAutoComplete
    $value = Yii::app()->request->getParam('q');
    $responseJson = false;

    //  для CJuiAutoComplete
    if( !$value )
    {
      $value = Yii::app()->request->getParam('term');
      $responseJson = true;
    }

    if( $modelClass && $field && $value )
    {
      $criteria = new CDbCriteria();
      $criteria->addSearchCondition($field, $value);
      $criteria->limit = 10;

      /** @var CActiveRecord[] $data */
      $data = $modelClass::model()->findAll($criteria);
      $response = [];

      foreach($data as $item)
      {
        if( !in_array($item->$field, $response) )
        {
          $response[] = [
            'id' => $item->getPrimaryKey(),
            'value' => $item->$field
          ];
        }
      }

      if( !$responseJson )
      {
        echo implode("\n", CHtml::listData($response, 'id', 'value'));
      }
      else
      {
        echo json_encode($response);
      }
    }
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

  protected function doRedirectAfterTimeout()
  {
    $redirectUrl = strtr(Yii::app()->request->getRequestUri(), ['reloadAfterTimeout='.Yii::app()->request->getQuery('reloadAfterTimeout') => '']);

    if( $reloadAfterMs = intval(Yii::app()->request->getQuery('reloadAfterTimeout')) )
      Yii::app()->getClientScript()->registerScript("reloadAfterScript", "setTimeout(function(){
        window.location.href = '{$redirectUrl}';
      }, {$reloadAfterMs});");
  }

  /**
   * @return BActiveRecord
   */
  protected function createFilterModel()
  {
    $filter = new BFilter();

    return $filter->createFilterModel($this->modelClass);
  }

  /**
   * @param BActiveRecord $model
   */
  protected function saveModel($model)
  {
    $this->performAjaxValidation($model);
    $attributes = Yii::app()->request->getPost(CHtml::modelName(get_class($model)));

    if( isset($attributes) )
    {
      $model->setAttributes($attributes);

      if( $model->save() )
      {
        $this->redirectAfterSave($model);
      }
    }
  }

  /**
   * Проводим валидацию и сохраняем несколько связанных моделей
   * Все модели должны быть связаны по первичному ключу
   *
   * @param BActiveRecord[] $models
   * @param bool $extendedSave пытаемся сохранить все данные post, вызывая соответствующие методы контроллера
   * @param bool $redirectToUpdate перенаправление на action update
   *
   * @throws CDbException
   * @throws CHttpException
   */
  protected function saveModels($models, $extendedSave = true, $redirectToUpdate = true)
  {
    $this->performAjaxValidationForSeveralModels($models);

    if( Yii::app()->request->isPostRequest && $this->validateModels($models) )
    {
      Yii::app()->db->beginTransaction();

      $modelNames = array_map(function ($data) {
        return CHtml::modelName(get_class($data));
      }, $models);
      $unsavedKeys = array_diff(array_keys($_POST), $modelNames);
      $primaryModel = $models[0];

      foreach($models as $key => $model)
      {
        if( $key !== 0 )
          $model->setPrimaryKey($primaryModel->getPrimaryKey());

        if( !$model->save(false) )
        {
          Yii::app()->db->currentTransaction->rollback();
          throw new CHttpException(500, 'Can`t save '.get_class($model).' model');
        }
      }

      if( $extendedSave )
      {
        $resultSaveMaximumPostData = $this->saveMaximumPostData($unsavedKeys, $primaryModel);

        if( !$resultSaveMaximumPostData )
        {
          Yii::app()->db->currentTransaction->rollback();

          return;
        }
      }

      Yii::app()->db->currentTransaction->commit();

      if( $redirectToUpdate )
        $this->redirectAfterSave($primaryModel);
    }
  }

  /**
   * @param BActiveRecord[] $models
   *
   * @return bool
   */
  protected function validateModels($models)
  {
    $valid = !empty($models);

    foreach($models as $model)
    {
      $post = Yii::app()->request->getPost(CHtml::modelName(get_class($model)));
      $model->setAttributes($post);
      $valid = $model->validate() && $valid && !empty($post) && $this->validateRelatedModels($model);
    }

    return $valid;
  }

  /**
   * @param BActiveRecord $model
   *
   * @return bool
   */
  protected function validateRelatedModels($model)
  {
    $success = true;

    foreach($this->getModelsAllowedForSave() as $relationName => $modelName)
    {
      if( !($postData = Yii::app()->request->getPost(CHtml::modelName($modelName), null)) )
        continue;

      $models = $model->prepareModels($relationName, $postData);
      $success = $model->validateRelatedModels($models);

      if( !$success )
        break;
    }

    return $success;
  }

  /**
   * @param BActiveRecord $model
   */
  protected function redirectAfterSave($model)
  {
    Yii::app()->user->setFlash('success', 'Запись успешно '.($model->isNewRecord ? 'создана' : 'сохранена').'.');

    if( Yii::app()->request->getParam('action') )
      $this->redirect($this->getBackUrl());
    else
    {
      $redirectData = CMap::mergeArray(array('id' => $model->getPrimaryKey()), $_GET);
      $redirectUrl = $this->createUrl($this->id.'/update', $redirectData);

      $this->redirect($redirectUrl);
    }
  }

  /**
   * @param BActiveRecord $model
   */
  protected function actionSave($model)
  {
    $this->saveModels(array($model));
    $this->render('_form', array('model' => $model));
  }

  /**
   * Performs the AJAX validation.
   *
   * @param BActiveRecord $model the model to be validated
   */
  protected function performAjaxValidation($model)
  {
    if( Yii::app()->request->getPost('ajax') === $model->getFormId() )
    {
      echo CActiveForm::validate($model);
      Yii::app()->end();
    }
  }

  /**
   * @param BActiveRecord[] $models
   */
  protected function performAjaxValidationForSeveralModels($models)
  {
    if( Yii::app()->request->getPost('ajax') === $models[0]->getFormId() )
    {
      $result = array();

      foreach($models as $model)
      {
        $errors = CJavaScript::jsonDecode(CActiveForm::validate($model));
        $result = CMap::mergeArray($result, $errors);
      }

      echo CJavaScript::jsonEncode($result);
      Yii::app()->end();
    }
  }

  /**
   * Проверям наличие в контроллере методов, чтобы сохранить данные из post
   *
   * @param array $unsavedKeys
   * @param CActiveRecord|BackendActiveRecordTrait $primaryModel
   *
   * @return bool
   */
  protected function saveMaximumPostData(array $unsavedKeys, CActiveRecord $primaryModel)
  {
    foreach($unsavedKeys as $key)
    {
      $notBreakTransaction = true;

      $method = 'save'.$key;
      $data = Yii::app()->request->getPost($key);

      if( empty($data) || !is_array($data) )
        continue;

      if( in_array($key, $this->getModelsAllowedForSave()) )
      {
        if( method_exists($this, $method) )
        {
          $notBreakTransaction = call_user_func_array(array($this, $method), array($data, $primaryModel));
        }
        else
        {
          $notBreakTransaction = $primaryModel->saveRelatedModels(array_search($key, $this->getModelsAllowedForSave()), $data);
        }
      }
      else
      {
        $relations = $primaryModel->relations();
        foreach($relations as $relationName => $relationData)
        {
          $relationModelName = Arr::get($relationData, 1);
          if( $relationModelName == $key )
          {
            $notBreakTransaction = $primaryModel->saveRelatedModels($relationName, $data);
          }
        }
      }

      if( !$notBreakTransaction )
        return false;
    }

    return true;
  }

  /**
   * Возвращает массив разрешенных для сохнанеия релейшенов в формате 'relationName' => 'postPrefix'
   * пример: array('variants' => 'BProductParamVariant').
   * Если в котроллере есть метод с именем save{postPrefix}($data, BActiveRecord $parentModel),
   * то для сохнания данных $_POST[{postPrefix}} будет вызван он.
   * @return array
   */
  protected function getModelsAllowedForSave()
  {
    return array();
  }

  /**
   * @param CAction $action
   *
   * @throws BTestRedirectException
   * @throws CHttpException
   */
  protected function checkAccess(CAction $action)
  {
    if( !AccessHelper::checkAccessByClasses($this->module, $this) )
    {
      if( !Yii::app()->user->isGuest )
        throw new CHttpException(403, 'Доступ запрещен.');
      else
      {
        if( Yii::app()->request->isAjaxRequest )
          throw new CHttpException(401, 'Требуется авторизация');

        Yii::app()->user->setReturnUrl(Yii::app()->request->requestUri);
        $this->redirect(Yii::app()->baseUrl.'/base');
      }
    }
  }
}