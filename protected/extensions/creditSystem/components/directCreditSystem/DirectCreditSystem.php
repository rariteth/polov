<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @link http://dc2b.ru/files/dc_api.pdf
 */
use argilla\order\domains\Order;
/**
 * Class DirectCreditSystem
 */
class DirectCreditSystem implements CreditSystemInterface
{
  /**
   * @var DirectCreditConfig
   */
  protected $config;

  /**
   * @var array
   */
  protected $products;

  /**
   * @var array
   */
  protected $order;

  public function setConfig(AbstractCreditSystemConfig $config)
  {
    $this->config = $config;
  }

  public function getName()
  {
    return $this->config->getName();
  }

  public function setOrder(Order $order)
  {
    $this->order = [
      'order' => $order->getId(),
      'phone' => ViewHelper::getClearPhone($order->getBuyer()->getPhone())
    ];

    $this->products = [];
    foreach($order->getProducts() as $key => $product)
    {
      $productData = [
        'id' => strval($key + 1),
        'price' => $product->getPrice(),
        'count' => $product->getCount(),
        'name' => $product->getName()
      ];

      if( $item = $product->items()->getItemByName('sectionName') )
        $productData['type'] = $item->getValue();

      $this->products[] = $productData;
    }
  }

  public function render()
  {
    Yii::app()->clientScript->registerCssFile($this->config->getCssUrl());
    Yii::app()->clientScript->registerScriptFile($this->config->getUrl(), SClientScript::POS_HEAD);
    Yii::app()->clientScript->registerScriptFile($this->config->getApiUrl(), SClientScript::POS_HEAD);
    $this->renderWidget();
  }

  protected function renderWidget()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'#Sctipt', "
    var dcDebugMode = ".($this->config->isDebug() ? 'true' : 'false').";
    var dbPartnerId = '".$this->config->getShopId()."';
    var checkDCError = function(error) {
      alert(error);
    }
    
    DCLoans(dbPartnerId, 'delProduct', false, function(result) {
    
      if( $('#credit-redirect-popup').length > 0 )
        $.overlayLoader(false, $('#credit-redirect-popup'));
    
      if( result.status === false ) {
        checkDCError(result.error);
        return;
      }
      
      DCLoans(dbPartnerId, 'addProduct', { products : ".json_encode($this->products)." }, function(result) {
      
        if( result.status === false ) {
          checkDCError(result.error);
          return;
        }
        
        DCLoans(dbPartnerId, 'saveOrder', ".json_encode($this->order).", function(result) {
          if( result.status === false )
            checkDCError(result.error);
        }, dcDebugMode);          

      }, dcDebugMode);
      
    }, dcDebugMode);
  ", SClientScript::POS_READY);
  }
}