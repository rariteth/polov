<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\sberbankPayment\components\api;

class ApiConfig
{
  const ACTION_NAME = 'afterPay';

  const ACTION_TYPE = 'type';

  const ACTION_TYPE_SUCCESS = 'success';

  const ACTION_TYPE_FAIL = 'fail';

  const CURRENCY_RUB = 643;

  //'https://62.76.205.3:443/payment/webservices/merchant-ws?wsdl';
  const WSDL_URL = 'https://securepayments.sberbank.ru/payment/webservices/merchant-ws?wsdl';

  //'https://62.76.205.110:443/payment/webservices/merchant-ws?wsdl';
  const WSDL_URL_DEBUG = 'https://3dsec.sberbank.ru/payment/webservices/merchant-ws?wsdl';

  private $debugMode;

  private $login;

  private $password;

  private $returnUrl;

  private $failUrl;

  private $descriptionTemplate;

  private $useHold;

  public function __construct()
  {
    $this->setLogin(env('SBERBANK_LOGIN'));
    $this->setPassword(env('SBERBANK_PASSWORD'));
    $this->setDebugMode(env('SBERBANK_DEBUG', true));
    $this->setReturnUrl(\Yii::app()->createAbsoluteUrl('sberbankPayment/success'));
    $this->setFailUrl(\Yii::app()->createAbsoluteUrl('sberbankPayment/failed'));
    $this->setDescriptionTemplate('Оплата заказа №{orderId} на сайте '.\Yii::app()->name);
    $this->useHold = env('SBERBANK_USE_HOLD', false);
  }

  /**
   * @return mixed
   */
  public function getLogin()
  {
    return $this->login;
  }

  /**
   * @param mixed $login
   */
  public function setLogin($login)
  {
    $this->login = $login;
  }

  /**
   * @return mixed
   */
  public function getPassword()
  {
    return $this->password;
  }

  /**
   * @param mixed $password
   */
  public function setPassword($password)
  {
    $this->password = $password;
  }

  /**
   * @return mixed
   */
  public function isDebugMode()
  {
    return $this->debugMode;
  }

  /**
   * @param mixed $debugMode
   */
  public function setDebugMode($debugMode)
  {
    $this->debugMode = $debugMode;
  }

  /**
   * @return int - по стандарту ISO 4217
   */
  public function getCurrency()
  {
    return self::CURRENCY_RUB;
  }

  /**
   * @return mixed
   */
  public function getReturnUrl()
  {
    return $this->returnUrl;
  }

  /**
   * @param mixed $returnUrl
   */
  public function setReturnUrl($returnUrl)
  {
    $this->returnUrl = $returnUrl;
  }

  /**
   * @param $orderId
   *
   * @return mixed
   */
  public function getDescriptionTemplate($orderId)
  {
    return strtr($this->descriptionTemplate, ['{orderId}' => $orderId]);
  }

  /**
   * @param mixed $descriptionTemplate
   */
  public function setDescriptionTemplate($descriptionTemplate)
  {
    $this->descriptionTemplate = $descriptionTemplate;
  }

  /**
   * @return string
   */
  public function getWSDLUrl()
  {
    return $this->isDebugMode() ? self::WSDL_URL_DEBUG : self::WSDL_URL;
  }

  /**
   * @return mixed
   */
  public function getFailUrl()
  {
    return $this->failUrl;
  }

  /**
   * @param mixed $failUrl
   */
  public function setFailUrl($failUrl)
  {
    $this->failUrl = $failUrl;
  }

  public function setHoldMode(bool $holdMode)
  {
    $this->useHold = $holdMode;
  }

  public function isUseHold()
  {
    return $this->useHold;
  }
}