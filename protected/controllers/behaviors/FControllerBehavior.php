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

  /**
   * @var FForm
   */
  private $contactsForm;

  /**
   * @var FForm
   */
  private $fastOrderForm;

  /**
   * @var FForm
   */
  private $favoritesOrderForm;

  /**
   * @var FForm
   */
  private $requestForm;

  /**
   * @var FForm
   */
  private $promoCodeRequestForm;

  /**
   * @var FForm
   */
  private $buyCheaperRequestForm;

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

  /**
   * @return FForm
   */
  public function getContactsForm()
  {
    if( !isset($this->contactsForm) )
    {
      $this->contactsForm = new FForm('ContactsForm', new Contacts());
      $this->contactsForm->action = Yii::app()->createUrl('contact/form');
    }

    return $this->contactsForm;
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
  public function getFavoritesOrderForm()
  {
    if( !isset($this->favoritesOrderForm) )
    {
      $this->favoritesOrderForm = new FForm('frontend.forms.order.FavoritesOrder', new Order('favoritesOrder'));
      $this->favoritesOrderForm->action = Yii::app()->createUrl('basket/favoritesOrder');
      $this->favoritesOrderForm->formName = 'FavoritesOrder';
    }

    return $this->favoritesOrderForm;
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

  public function getPromoCodeRequestForm()
  {
    if( !isset($this->promoCodeRequestForm) )
    {
      $this->promoCodeRequestForm = new FForm('frontend.forms.PromoCodeRequestForm', new PromoCodeRequest());
      $this->promoCodeRequestForm->action = Yii::app()->createUrl('product/requestPromoCode');
    }

    return $this->promoCodeRequestForm;
  }

  public function getBuyCheaperRequestForm()
  {
    if( !isset($this->buyCheaperRequestForm) )
    {
      $this->buyCheaperRequestForm = new FForm('frontend.forms.BuyCheaperRequestForm', new BuyCheaperRequest());
      $this->buyCheaperRequestForm->action = Yii::app()->createUrl('product/requestBuyCheaper');
    }

    return $this->buyCheaperRequestForm;
  }
}