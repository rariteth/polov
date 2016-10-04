<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Документация:
 * @link https://www.rsb.ru/upload/doc/credits/online-credit-partners.zip
 */
class RussianStandardCreditSystem implements CreditSystemInterface
{
  /**
   * @var RussianStandardConfig
   */
  protected $config;

  /**
   * @var PayableOrder
   */
  protected $payableOrder;

  public function getName()
  {
    return $this->config->getName();
  }

  public function setConfig(AbstractCreditSystemConfig $config)
  {
    $this->config = $config;
  }

  public function setOrder(PayableOrder $order)
  {
    $this->payableOrder = $order;
  }

  public function render()
  {
    $url = $this->buildUrl();

    Yii::app()->clientScript->registerScript(__CLASS__.'#Script', "
      location.href = '".$url."';
    ", SClientScript::POS_READY);

    return '';
  }

  protected function buildUrl()
  {
    $params = [];
    $params['idTpl'] = $this->config->getShopId();
    $params['TTName'] = strtr(Yii::app()->request->getHostInfo(), ['http://' => '', 'https://' => '']);
    $params['UserName'] = $this->payableOrder->getUserFirstName();
    $params['UserMail'] = $this->payableOrder->getUserEmail();
    $params['NPhone'] = $this->payableOrder->getUserPhone();
    $params['Order'] = $this->payableOrder->getId();

    $products = $this->payableOrder->getProducts();
    $params['TCount'] = count($products);

    foreach($products as $index => $product)
    {
      $suffix = '_'.($index + 1);
      $params['TC'.$suffix] = $product->getAmount();
      $params['TPr'.$suffix] = $product->getPrice();
      $params['TName'.$suffix] = $product->getName();
    }

    return $this->config->getUrl().'?'.http_build_query($params);
  }
}