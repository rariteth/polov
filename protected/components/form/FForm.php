<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>, Sergey Glagolev <glagolev@shogo.ru>, Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Компонент для работы с формами
 * Class FForm
 * @property string $returnUrl
 * @property string $successMessage
 */
class FForm extends CForm
{
  public static $DEFAULT_FORMS_PATH = 'frontend.forms.';

  public $formName;

  public $layout = FormLayouts::FORM_LAYOUT;

  public $elementsLayout;

  public $inputElementClass = 'FFormInputElement';

  public $activeForm = [
    'class' => 'CActiveForm',
    'enableAjaxValidation' => true,
    'htmlOptions' => [
      'data-ajax-file-submit' => true
    ]
  ];

  public $ajaxSubmit = true;

  public $validateOnSubmit = true;

  public $validateOnChange = true;

  public $autocomplete = false;

  public $loadFromSession = false;

  /**
   * @var bool $setUserData флаг подстановки пользовательски данных в форму
   */
  public $setUserData = true;

  public $clearAfterSubmit = false;

  /**
   * @var bool Скрол к невалидним элементам
   */
  public $scrollToInvalidField = false;

  /**
   * @var int Время прокрутки
   */
  public $scrollTime = 400;

  /**
   * @var int Отступ с верху невалидного элемнта
   */
  public $scrollTopMargin = 50;

  /** @var int Счетчие количества отрисованных форм. Нужен для вывода одной формы в нескольких местах одной страницы */
  public $renderCounter = 0;

  protected $layoutViewParams = array();

  /**
   * @var int
   */
  protected $redirectDelay;

  /**
   * @var string
   */
  protected $redirectUrl;

  /**
   * @var bool
   */
  protected $status = false;

  /**
   * @var FormSessionStore
   */
  protected $sessionStore;

  /**
   * @var FormFilesSaver
   */
  protected $fileSaver;

  public function __construct($config, $model = null, $parent = null)
  {
    if( is_string($config) )
    {
      $config = strpos($config, '.') !== false ? $config : static::$DEFAULT_FORMS_PATH.$config;
      $this->formName = get_class($model);
    }
    else if( is_array($config) )
    {
      $this->formName = Arr::get($config, 'name');
    }

    $this->sessionStore = new FormSessionStore($this->formName);
    $this->fileSaver = new FormFilesSaver();

    parent::__construct($config, $model, $parent);
  }

  /**
   * Возвращает html код формы вместе со скриптами
   * @return string
   */
  public function renderAjax(): string
  {
    Yii::app()->clientScript->blockLoadMainScripts = true;
    $formContent = $this->render();
    Yii::app()->getClientScript()->render($scripts);
    $formContent .= $scripts;
    return $formContent;
  }

  public function __toString()
  {
    return $this->render();
  }

  /**
   * @param bool $status
   *
   * @return void
   */
  public function setStatus($status)
  {
    $this->status = $status;
  }

  /**
   * @return bool
   */
  public function getStatus()
  {
    return $this->status;
  }

  /**
   * Добавление всплывающего окна после отправки формы
   * @HINT сообщение добавляется только при отправки формы НЕ через ajax
   *
   * @param string $message
   * @param string $type
   */
  public function setFlashMessage($message, $type = 'success')
  {
    if( $this->ajaxSubmit == false )
      Yii::app()->user->setFlash($type, $message);
  }

  /**
   * @param int $delay
   * @param string $url
   *
   * @return void
   */
  public function setRedirectDelay($delay, $url = null)
  {
    $this->redirectDelay = $delay;
    $this->redirectUrl = !empty($url) ? $url : Yii::app()->request->requestUri;
    $this->registerRedirectScript();
  }

  /**
   * @param null $defaultUrl
   *
   * @return mixed
   */
  public function getReturnUrl($defaultUrl = null)
  {
    return Yii::app()->user->getState('__'.$this->formName.'ReturnUrl', $defaultUrl === null ? Yii::app()->getRequest()->getScriptUrl() : CHtml::normalizeUrl($defaultUrl));
  }

  /**
   * @param string $value
   */
  public function setReturnUrl($value)
  {
    Yii::app()->user->setState('__'.$this->formName.'ReturnUrl', $value);
  }

  /**
   * @param $message
   */
  public function setSuccessMessage($message)
  {
    Yii::app()->user->setFlash('__'.$this->formName.'Success', $message);
  }

  /**
   * @return string
   */
  public function getSuccessMessage()
  {
    return Yii::app()->user->getFlash('__'.$this->formName.'Success');
  }

  /**
   * @param $message
   */
  public function setErrorMessage(array $message)
  {
    Yii::app()->user->setFlash('__'.$this->formName.'Error', $message);
  }

  /**
   * @return mixed
   */
  public function getErrorMessage()
  {
    return Yii::app()->user->getFlash('__'.$this->formName.'Error');
  }

  public function renderBegin()
  {
    $this->beforeRender();

    $options = array(
      'validateOnSubmit' => $this->validateOnSubmit,
      'validateOnChange' => $this->validateOnChange
    );

    if( $this->autocomplete === false )
      $this->activeForm['htmlOptions']['autocomplete'] = 'off';

    $this->activeForm['clientOptions'] = CMap::mergeArray($options, Arr::get($this->activeForm, 'clientOptions', array()));

    return parent::renderBegin();
  }

  public function renderBody()
  {
    $output = array('{title}' => $this->renderTitle(),
      '{elements}' => $this->renderElements(),
      '{errors}' => $this->getActiveFormWidget()->errorSummary($this->getModel()),
      '{description}' => $this->description,
      '{buttons}' => $this->renderButtons());

    // Рендерим представления динамически
    $output = CMap::mergeArray($output, $this->renderLayoutViews($this->layout));

    return strtr($this->layout, $output);
  }

  /**
   * @param string $name
   * @param CFormElement $element
   * @param bool $forButtons
   */
  public function addedElement($name, $element, $forButtons)
  {
    if( isset($element->type) && in_array($element->type, array('text', 'password', 'tel', 'textarea')) )
      if( empty($element->attributes['class']) )
        $element->attributes['class'] = 'inp';
  }

  public function renderTitle()
  {
    $output = '';

    if( $this->title !== null )
    {
      if( $this->getParent() instanceof self )
      {
        $attributes = $this->attributes;
        unset($attributes['name'], $attributes['type']);
        $output = $this->title;
      }
      else
        $output = $this->title;
    }

    return $output;
  }

  public function renderButtons()
  {
    $output = '';

    foreach($this->getButtons() as $button)
    {
      $output .= $this->renderElement($this->modifySubmitButton($button));
    }

    return $output !== '' ? $output : '';
  }

  /**
   * Renders a single element which could be an input element, a sub-form, a string, or a button.
   *
   * @param mixed $element the form element to be rendered. This can be either a {@link CFormElement} instance
   * or a string representing the name of the form element.
   *
   * @return string the rendering result
   */
  public function renderElement($element)
  {
    if( is_string($element) )
    {
      if( ($e = $this[$element]) === null && ($e = $this->getButtons()->itemAt($element)) === null )
        return $element;
      else
        $element = $e;
    }
    if( $element->getVisible() )
    {
      if( $element instanceof CFormInputElement )
      {
        if( $element->type === 'hidden' )
          return "<div style=\"visibility:hidden\">\n".$element->render()."</div>\n";
        else
        {
          return $element->render()."\n";
        }
      }
      else if( $element instanceof CFormButtonElement )
        return $element->render()."\n";
      else
        return $element->render();
    }

    return '';
  }

  /**
   * Обработка формы: получение данных и валидация
   *
   * @param bool $loadData
   *
   * @return bool
   */
  public function process($loadData = true)
  {
    if( $this->loadFromSession )
      $this->loadFromSession();

    if( !Yii::app()->request->isPostRequest )
      return false;

    if($loadData)
      $this->loadData();

    $errors = json_decode(CActiveForm::validate($this->getModels(), null, false), true);

    if( !$errors )
      return true;

    if( Yii::app()->request->isAjaxRequest )
    {
      $this->responseErrors($errors);
    }
    else
      $this->setErrorMessage($errors);

    return false;
  }

  public function responseErrors($errors = null)
  {
    if( is_null($errors) )
    {
      foreach($this->getModel()->getErrors() as $attribute => $errors)
        $result[CHtml::activeId($this->getModel(), $attribute)] = $errors;

      $errors = $result;
    }

    $responseData = new ResponseData();
    $responseData->setValidationErrors(json_encode($errors));

    if( $this->scrollToInvalidField )
    {
      $responseData->scrollTo('#'.key($errors), $this->scrollTime, $this->scrollTopMargin);
    }

    Yii::app()->response->json($responseData);
  }

  /**
   * Посылает сообщение о успешной обработке данных
   *
   * @param string|ResponseData $data - сообщение или объект ResponseData
   * @param bool $scrollToMessage - скролить страницу на сообщение
   * @param bool $end - завершить работу скрипта
   */
  public function responseSuccess($data, $scrollToMessage = false, $end = true)
  {
    if( !($data instanceof ResponseData) )
    {
      $responseData = new ResponseData();
      $responseData->setFormMessage($data);
    }
    else
    {
      $responseData = $data;
    }
    $responseData->addEvent('response.success', ['form' => $this->formName]);

    if( $scrollToMessage )
      $responseData->scrollToMessage();

    Yii::app()->response->json($responseData, $end);
  }

  /**
   * Валидация и сохранение данных в модель
   *
   * @param bool $loadData
   *
   * @return bool
   * @throws CException
   * @throws CHttpException
   */
  public function save($loadData = true)
  {
    if( $this->process($loadData) )
    {
      Yii::app()->db->beginTransaction();

      /**
       * @var CActiveRecord $model
       */
      foreach($this->getModels() as $model)
      {
        if( !($model instanceof CActiveRecord) )
          continue;

        if( get_class($model) !== get_class($this->model) )
        {
          $foreignKey = null;

          foreach($this->model->getMetaData()->relations as $relation)
            if( $relation->className == get_class($model) )
              $foreignKey = $relation->foreignKey;

          if( !$foreignKey )
            throw new CHttpException(500, 'Can`t get foreign key for '.get_class($model));

          $model->$foreignKey = $this->model->getPrimaryKey();
        }

        if( !$model->save(false) )
        {
          Yii::app()->db->currentTransaction->rollback();
          throw new CHttpException(500, 'Can`t save '.get_class($this->model).' model');
        }

        $this->fileSaver->saveFilesByModel($model);
      }

      Yii::app()->db->currentTransaction->commit();

      if( $this->clearAfterSubmit )
        $this->clearSession();

      $this->setStatus(true);

      return true;
    }

    return false;
  }

  public function saveToSession()
  {
    if( $model = $this->getModel() )
      $this->sessionStore->saveModelData($model);

    foreach($this->getElements() as $element)
      if( $element instanceof self )
        $element->saveToSession();
  }

  public function loadFromSession()
  {
    if( $model = $this->getModel() )
    {
      $this->sessionStore->loadModelData($model);
    }

    foreach($this->getElements() as $element)
      if( $element instanceof self )
        $element->loadFromSession();
  }

  public function clearSession()
  {
    if( $models = $this->getModels() )
      $this->sessionStore->clearSession($models);
  }

  public function clearField($field)
  {
    $this->sessionStore->clearField($this->model, $field);
    $this->model->{$field} = null;
  }

  public function ajaxValidation()
  {
    if( Yii::app()->request->isAjaxRequest && Yii::app()->request->getParam('ajax')  )
    {
      if( $this->loadFromSession )
        $this->saveToSession();

      $this->loadData();

      $result = $this->performAjaxValidation();
      echo json_encode($result);
      Yii::app()->end();
    }
  }

  protected function performAjaxValidation()
  {
    $result = array();

    if( $this->getModel() !== null )
    {
      $this->getModel()->validate();

      foreach($this->getModel()->getErrors() as $attribute => $errors)
        $result[CHtml::activeId($this->getModel(), $attribute)] = $errors;

      foreach($this->getElements() as $element)
        if( $element instanceof self )
          $result = CMap::mergeArray($result, $element->performAjaxValidation());
    }

    return $result;
  }

  public function isTabular()
  {
    return false;
  }

  public function sendNotification($email, $vars = array())
  {
    Yii::app()->notification->send($this->model, $vars, $email);
  }

  public function sendNotificationBackend($vars = array())
  {
    $vars = CMap::mergeArray($vars, array('model' => $this->model));
    Yii::app()->notification->send(get_class($this->model).'Backend', $vars, null, 'backend');
  }

  public function addLayoutViewParams($data)
  {
    $this->layoutViewParams[] = $data;
  }

  public function insertAfter($after, $element, $key)
  {
    $elements = $this->getElements()->toArray();
    Arr::insertAfter($elements, $key, $element, $after);

    $this->getElements()->clear();
    $this->getElements()->copyFrom($elements);
  }

  /**
   * Подставляет пользовательские данных в форму
   */
  public function setUserData()
  {
    if( Yii::app()->user->isGuest )
      return;

    /**
     * @var SActiveRecord $model
     */
    foreach($this->getModels() as $model)
    {
      if( $this->loadFromSession && $this->sessionStore->getDataByModel($model) )
        continue;

      $attributes = array('email' => Yii::app()->user->getEmail());
      $attributes = CMap::mergeArray($attributes, Yii::app()->user->profile->getAttributes());

      foreach($model->getAttributes() as $attribute => $value)
      {
        if( empty($value) && !empty($attributes[$attribute]) )
        {
          if( $model instanceof CFormModel )
          {
            $model->{$attribute} = $attributes[$attribute];
          }
          else
          {
            $model->setAttribute($attribute, $attributes[$attribute]);
          }
        }
      }
    }
  }

  /**
   * Создание скрипта для редиректа после сабмита формы
   * @return void
   */
  protected function registerRedirectScript()
  {
    $script = 'setTimeout(function(){
      location.href = "'.$this->redirectUrl.'";
    }, '.$this->redirectDelay.');';

    Yii::app()->getClientScript()->registerScript("redirectAfterSubmit", $script, CClientScript::POS_LOAD);
  }

  protected function renderLayoutViews($layout)
  {
    $replaceArray = array();

    if( preg_match_all('/{view:(.+)}/', $layout, $matches) )
    {
      foreach($matches[0] as $key => $value)
        $replaceArray[$value] = Yii::app()->controller->renderPartial($matches[1][$key], isset($this->layoutViewParams[$key]) ? $this->layoutViewParams[$key] : null, true);
    }

    return $replaceArray;
  }

  protected function modifySubmitButton($button)
  {
    if( !$this->ajaxSubmit || !isset($button->name) )
      return $button;

    if( !isset($button->attributes['ajax']) )
      $button->attributes['ajax'] = [];

    $button->attributes['ajax'] = CMap::mergeArray($button->attributes['ajax'], [
      'type' => 'POST',
      'dataType' => 'json',
      'contentType' => false,
      'processData' => false,
      'beforeSend' => 'function() {
        // отправляем Url источника формы
        //var params = typeof(this.data) === "string" ? $.deparam.querystring(this.data) : this.data;
        //params["sourceUrl"] = window.location.href;
        //this.data = $.param(params);
        var $form = $("#'.$this->getActiveFormWidget()->id.'");
        var $formData = new FormData($form[0]);
        $formData.append("sourceUrl", window.location.href);
        this.data = $formData;
        //$("#'.$this->getActiveFormWidget()->id.'").data("settings").submitting = true;
        argilla.event();
        $.mouseLoader(true);
      }',
      'url' => $this->action,
      'success' => 'function(resp){argilla.checkResponse(resp, $("#'.$this->getActiveFormWidget()->id.'"))}',
      'error' => 'function(resp){alert(resp.responseText)}',
    ]);

    $button->attributes['id'] = $this->getActiveFormWidget()->id.'_'.$button->name;

    return $button;
  }

  protected function beforeRender()
  {
    $this->renderCounter++;

    $this->returnUrl = Yii::app()->request->getUrl();
    $message = $this->getSuccessMessage();

    if( !empty($message) )
      return $message;
    else
    {
      $errors = $this->getErrorMessage();
      if( !empty($errors) )
      {
        $this->model->clearErrors();
        $this->model->addErrors($errors);
      }
    }

    if( $this->loadFromSession )
    {
      $this->loadFromSession();
    }

    if( $this->setUserData )
    {
      $this->setUserData();
    }
  }
}