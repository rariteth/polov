<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\avangard\api;

class Config
{
  public function getWsdlUrl()
  {
    return 'https://www.avangard.ru/iacq/AcqService?wsdl';
  }

  public function getShopId()
  {
    return env('AVANGARD_SHOP_ID');
  }

  public function getPassword()
  {
    return env('AVANGARD_PASSWORD');
  }

  public function getLanguage()
  {
    return 'RU';
  }

  public function getBackUrl()
  {
    return \Yii::app()->createAbsoluteUrl('index/index');
  }

  public function getPayUrl()
  {
    return 'https://www.avangard.ru/iacq/pay';
  }
}