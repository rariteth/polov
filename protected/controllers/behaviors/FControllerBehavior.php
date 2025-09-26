<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers.behaviors
 */
use argilla\collection;
Yii::import('frontend.share.behaviors.SBehavior');
/**
 * Class FControllerBehavior
 * @var Contact $headerContacts
 */
class FControllerBehavior extends SBehavior
{
  /**
   * @var FForm
   */
  private $loginPopupForm;

  /**
   * @var FForm
   */
  private $callbackForm;

  private $installmentForm;

  private $montajForm;

  private $samplesForm;

  /**
   * @var FForm
   */
  private $fastOrderForm;

  /**
   * @var FForm
   */
  private $requestForm;

  /**
   * @var argilla\collection\FBasket
   */
  private $basket;

  /**
   * @var argilla\collection\FFavorite
   */
  private $favorite;

  /**
   * @var argilla\collection\FVisited
   */
  private $visited;

  /**
   * @var argilla\collection\FCompare
   */
  private $compare;

  /**
   * @var MenuBuilder
   */
  private $menuBuilder;

  private $citys;

  private $curcity;

  public function init()
  {
    if( Yii::app()->request->getQuery('debug') )
      Yii::app()->clientScript->registerScript('debugScript', "argilla.setDebugMode(true);", CClientScript::POS_END);
  }

  /**
   * @return argilla\collection\FBasket|null
   */
  public function getBasket()
  {
    if( !isset($this->basket) )
    {
      $this->basket = new argilla\collection\FBasket('basket', array('offer'));
      $this->basket->ui->ajaxUrl = Yii::app()->createUrl('basket/ajax');
      $this->basket->ui->addButtonAjaxUrl = Yii::app()->createUrl('basket/ajax');
      $this->basket->ui->classAlreadyInCollection = 'active';
      $this->basket->ui->collectionUrl = Yii::app()->createUrl('order/firstStep');
      $this->basket->collection->collectionItemsForSum = argilla\collection\components\FCollection::COLLECTION_ITEMS_ROOT;
      $this->basket->ui->addThroughButtonAjaxUrl = Yii::app()->createUrl('choosePickpoint/choosePickpoint');
    }

    return $this->basket;
  }

  public function getFavorite()
  {
    if( !isset($this->favorite) )
    {
      $this->favorite = new argilla\collection\FFavorite('favorite');
      $this->favorite->ui->ajaxUrl = Yii::app()->controller->createUrl('favorite/index');
      $this->favorite->ui->classAlreadyInCollection = 'active';
    }

    return $this->favorite;
  }

  public function getVisited()
  {
    if( !isset($this->visited) )
    {
      $this->visited = new argilla\collection\FVisited('visited');
      $this->visited->ui->ajaxUrl = Yii::app()->createUrl('visited/index');
    }

    return $this->visited;
  }

  /**
   * @return argilla\collection\FCompare
   */
  public function getCompare()
  {
    if( !isset($this->compare) )
    {
      $this->compare = new argilla\collection\FCompare('compare');
      $this->compare->ui->ajaxUrl = Yii::app()->createUrl('compare/index');
      $this->compare->ui->addButtonAjaxUrl = Yii::app()->createUrl('compare/add');
      $this->compare->ui->classAlreadyInCollection = 'active';
    }

    return $this->compare;
  }

  /**
   * @return MenuBuilder
   */
  public function getMenuBuilder()
  {
    if( !isset($this->menuBuilder) )
    {
      $this->menuBuilder = new MenuBuilder();
    }

    return $this->menuBuilder;
  }

  /**
   * @return FForm
   */
  public function getLoginPopupForm()
  {
    if( !isset($this->loginPopupForm) )
    {
      $this->loginPopupForm = new FForm('LoginPopupForm', new Login());
      $this->loginPopupForm->action = Yii::app()->createUrl('user/login');
      $this->loginPopupForm->ajaxSubmit = false;
      $this->loginPopupForm->validateOnChange = false;
      $this->loginPopupForm->validateOnSubmit = false;
      $this->loginPopupForm->autocomplete = true;
    }

    return $this->loginPopupForm;
  }

  /**
   * @return FForm
   */
  public function getCallbackForm()
  {
    if( !isset($this->callbackForm) )
    {
      $this->callbackForm = new FForm('CallbackForm', new Callback());
      $this->callbackForm->action = Yii::app()->createUrl('callback/index');
    }

    return $this->callbackForm;
  }

  public function getInstallmentForm()
  {
    if( !isset($this->installmentForm) )
    {
      $this->installmentForm = new FForm('InstallmentForm', new Callback());
      $this->installmentForm->action = Yii::app()->createUrl('callback/index');
    }

    return $this->installmentForm;
  }

  public function getMontajForm()
  {
    if( !isset($this->montajForm) )
    {
      $this->montajForm = new FForm('MontajForm', new Callback());
      $this->montajForm->action = Yii::app()->createUrl('callback/index');
    }

    return $this->montajForm;
  }

  public function getSamplesForm()
  {
    if( !isset($this->samplesForm) )
    {
      $this->samplesForm = new FForm('SamplesForm', new Callback());
      $this->samplesForm->action = Yii::app()->createUrl('callback/index');
    }

    return $this->samplesForm;
  }

  public function getCitys()
  {
    $model = Contact::model()->findByAttributes(['sysname' => 'base']);
    $items = Contact::model()->findAllByAttributes(['parent' => $model->id]);

    $this->citys = $items;

    return $this->citys;
  }

  public function getCurCity()
  {
    $this->curcity['url'] = '';
    $this->curcity['name'] = 'Москва';
    $this->curcity['id'] = 2;

    if( $location = Yii::app()->location->getCurrentLocation() )
    {
      $this->curcity['real'] = $location->getCity();
      $cityname = Contact::model()->findByAttributes(['name' => $location->getCity()]);
      if($cityname){
        if($cityname->name != 'Москва'){
          $this->curcity['url'] = '/'.$cityname->url;
          $this->curcity['name'] = $cityname->name;
          $this->curcity['id'] = $cityname->id;
        }
        $this->curcity['map'] = $cityname->map;
      }
    }

    return $this->curcity;
  }

  /**
   * @return FForm
   */
  public function getFastOrderForm()
  {
    if( !isset($this->fastOrderForm) )
    {
      $this->fastOrderForm = new FForm('frontend.forms.order.FastOrder', new Order('fastOrder'));
      $this->fastOrderForm->action = Yii::app()->createUrl('basket/fastOrder');
      $this->fastOrderForm->formName = 'FastOrder';
    }

    return $this->fastOrderForm;
  }

  /**
   * @return FForm
   */
  public function getRequestForm()
  {
    if( !isset($this->requestForm) )
    {
      $this->requestForm = new FForm('frontend.forms.order.RequestProductForm', new RequestProduct);
      $this->requestForm->action = Yii::app()->createUrl('basket/request');
    }

    return $this->requestForm;
  }
}