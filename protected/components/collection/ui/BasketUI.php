<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\ui;

use \Arr;
use \Yii, \CHtml, \SClientScript;

class BasketUI extends CollectionUI
{
  public $classRepeatOrderButton = 'repeat-order-{keyCollection}';

  public $classTooltip = 'tooltip-{keyCollection}';

  protected $classOnCreditButton = 'js-on-credit-button';

  private $fastOrder;
  
  private $dumpOrder;

  private $requestProduct;

  /**
   * @param array|\CActiveRecord|\FCollectionElementBehavior|\OfferBehavior $data
   * @param string $text
   * @param array $htmlOptions
   * @param int $buttonType
   *
   * @return string
   */
  public function buttonAdd($data, $text = '', $htmlOptions = array(), $buttonType = self::BT_ADD_ALWAYS)
  {
    //Отслеживаем использование торговых предложений
    $basketObject = is_object($data) && $data->asa('offerBehavior') ? $data->getBasketObject() : $data;

    return parent::buttonAdd($basketObject, $text, $htmlOptions, $buttonType);
  }

  public function buttonAddThroughPopup($data, $text = '', $htmlOptions = array(), $buttonType = self::BT_ADD_ALWAYS)
  {
    //Отслеживаем использование торговых предложений
    $basketObject = is_object($data) && $data->asa('offerBehavior') ? $data->getBasketObject() : $data;

    return parent::buttonAddThroughPopup($basketObject, $text, $htmlOptions, $buttonType);
  }

  public function buttonAddEmpty($text = '', $htmlOptions = array(), $buttonType = self::BT_ADD_ALWAYS)
  {
    $validationClass = 'not-empty-validation';
    $this->appendHtmlOption($htmlOptions, $validationClass, 'class');

    return parent::buttonAdd(array(), $text, $htmlOptions, $buttonType);
  }

  public function buttonRepeatOrder($orderId, $text = '', $htmlOptions = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->classRepeatOrderButton);
    $this->appendHtmlOption($htmlOptions, $orderId, 'data-order-id');

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function buttonOnCredit($content = 'Кредит', $htmlOptions = [], $basketButtonSelector)
  {
    $htmlOptions['data-dependence-selector'] = $basketButtonSelector;
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => $this->classOnCreditButton]);

    return CHtml::tag('span', $htmlOptions, $content);
  }

  /**
   * @return PopupUI
   */
  public function getFastOrderUI()
  {
    if( is_null($this->fastOrder) )
    {
      $this->fastOrder = new PopupUI($this, 'fastOrder', $this->keyCollection);
    }

    return $this->fastOrder;
  }
  
  /**
   * @return PopupUI
   */
  public function getDumpOrderUI()
  {
    if( is_null($this->dumpOrder) )
      $this->dumpOrder = new PopupUI($this, 'dumpOrder', 'dump');
    
    return $this->dumpOrder;
  }
  
  /**
   * @return PopupUI
   */
  public function getRequestUI()
  {
    if( is_null($this->requestProduct) )
    {
      $this->requestProduct = new PopupUI($this, 'requestProduct', $this->keyCollection);
    }

    return $this->requestProduct;
  }

  protected function registerScripts()
  {
    parent::registerScripts();

    $this->getFastOrderUI()->registerScripts();
    $this->getDumpOrderUI()->registerScripts();
    $this->getRequestUI()->registerScripts();
    $this->registerScriptButtonRepeatOrder();
    $this->registerScriptButtonOnCredit();
  }

  protected function registerScriptButtonRepeatOrder()
  {
    $url = Yii::app()->controller->createUrl('basket/repeatOrder');

    $this->registerScript("$('body, .{$this->classRepeatOrderButton}').on('click', '.{$this->classRepeatOrderButton}', function(e){
      e.preventDefault();

      var collection = $.fn.collection('{$this->keyCollection}');

      collection.send({
        'url' : '{$url}',
        'data' : {'order-id' : $(this).data('order-id')}
      });
    });");
  }

  protected function registerScriptButtonOnCredit()
  {
    $this->registerScript("$('body').on('click', '.{$this->classOnCreditButton}', function(e) {
      e.preventDefault();
      var selector = $(this).data('dependence-selector');
      $(selector).data('onCredit', 1);
      $(selector).trigger('click');
    });", SClientScript::POS_LOAD);
  }
}