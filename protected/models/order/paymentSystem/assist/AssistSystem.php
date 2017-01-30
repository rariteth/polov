<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class AssistSystem
 */
class AssistSystem extends AbstractPaymentSystem
{
  /**
   * Признак двухстадийного режима работы при оплате по картам
   */
  const DELAY_MODE = 0;

  const SYSTEM_URL = 'https://payments207.paysecure.ru/';

  const TEST_SYSTEM_URL = 'https://test.paysecure.ru/';

  const PAYMENT_URL = 'pay/order.cfm';

  const CAPTURE_URL = 'charge/charge.cfm';

  /**
   * Результат успешной оплаты заказа
   */
  const PAYMENT_SUCCESS = 'AS000';

  public static $statuses = array(
    'Delayed' => 'Ожидает подтверждения оплаты',
    'In Process' => 'Заказ создан',
    'Approved' => 'Оплачен',
    'PartialApproved' => 'Оплачен частично',
    'PartialDelayed' => 'Подтвержден частично',
    'Canceled' => 'Отменен',
    'PartialCanceled' => 'Отменен частично',
    'Declined' => 'Отклонен',
    'Timeout' => 'Закрыт по истечении времени',
    'Waiting Stus' => 'Ожидает статуса',
    'NoFinished' => 'Не завершен!',
    'unknown' => 'Не определен',
  );

  /**
   * @var integer Идентификатор продавца в системе
   */
  protected $merchantId;

  /**
   * @var string Секретный ключ магазина
   */
  protected $secretKey;

  /**
   * @var string
   */
  protected $login;

  /**
   * @var string
   */
  protected $password;

  /**
   * @var bool Тестовый режим
   */
  protected $testMode;

  /**
   * @var string Метод отправки и получения данных от платежной системы
   */
  protected $requestMethod = 'POST';

  /**
   * @var string Метод передачи данных на страницу завершения платежа
   */
  protected $successUrlMethod = 'GET';

  /**
   * @var string Метод передачи данных на страницу завершения платежа
   */
  protected $failureUrlMethod = 'GET';

  /**
   * Возвращаем текстовый статус платежа
   *
   * @param $statusKey
   *
   * @return string
   */
  public static function getStatus($statusKey)
  {
    return isset(self::$statuses[$statusKey]) ? self::$statuses[$statusKey] : null;
  }

  /**
   * @param array $config
   * @throws CException
   */
  protected function setConfig($config = array())
  {
    if( empty($config) )
      $config = GlobalConfig::instance()->getServiceConfig($this->getId());

    foreach($config as $parameter => $value)
    {
      if( property_exists($this, $parameter) )
        $this->{$parameter} = $value;
    }
  }

  /**
   * @return string
   */
  public function getId()
  {
    return 'assist';
  }

  /**
   * @param bool $captureOutput
   *
   * @return string
   * @throws CException
   */
  public function renderWidget($captureOutput = false)
  {
    if( !$this->order )
      throw new CException(Yii::t('template', 'Невозможно инициировать платеж. Не задан заказ для оплаты'));

    $url = $this->getPaymentUrl(self::PAYMENT_URL);
    $request = $this->initPayment();
    $data = $url .'?'. http_build_query($request);

    if( $captureOutput )
    {
      return $data;
    }
    else
    {
      echo $data;
      return null;
    }
  }

  /**
   * Запрос на проведение операции клиринга
   *
   * @return array $response
   * @throws CException
   */
  public function getCapturePayment()
  {
    if( !$this->order )
      throw new CException(Yii::t('template', 'Не задан заказ для проведения клиринга платежа'));

    $request = array();
    $url = $this->getPaymentUrl(self::CAPTURE_URL);

    $request['Merchant_ID'] = $this->merchantId;
    $request['Billnumber'] = $this->order->getPaymentId();
    $request['Amount'] = $this->order->getAmount();
    $request['Login'] = $this->login;
    $request['Password'] = $this->password;

    $data = $this->doRequest($url, $request);
    $this->checkSignature($data);
    $this->setOrder($data['ordernumber']);

    return $data;
  }

  /**
   * Уведомление магазина платежной системой о результате платежа
   */
  public function processResultPayment()
  {
    $data = $this->getRequestData($this->requestMethod);
    $this->checkSignature($data);
    $this->setOrder($data['ordernumber']);
    $this->order->setPaymentId(Arr::get($data, 'billnumber'), array('system_id' => 'assist'));

    $payed = $data['responsecode'] == self::PAYMENT_SUCCESS;

    if( $this->order->setPaymentResult($payed, $data, $description) )
    {
      $params = array('firstcode' => 0, 'secondcode' => 0);
      $response = array(
        'order' => array(
          'billnumber' => $data['billnumber'],
          'packetdate' => date("d.m.Y H:i:s"),
        )
      );
    }
    else
    {
      $params = array('firstcode' => 1, 'secondcode' => 1);
      $response = array();
    }

    $this->sendXmlResponse($response, $params);
  }

  /**
   * Переход на страницу неудачной оплаты
   */
  public function failurePaymentResult()
  {
    $data = $this->getRequestData($this->failureUrlMethod);
    $this->setOrder($data['ordernumber']);

    return '';
  }

  /**
   * Переход на страницу удачной оплаты
   */
  public function successPaymentResult()
  {
    $data = $this->getRequestData($this->successUrlMethod);
    $this->setOrder($data['ordernumber']);
  }

  /**
   * Инициализация платежа для оправки его в платежную систему
   *
   * @return array|string
   * @throws Exception
   */
  protected function initPayment()
  {
    if( !$this->order )
      throw new Exception(Yii::t('template', 'Невозможно инициировать платеж. Не задан заказ для оплаты'));

    $request = array();
    $request['URL_RETURN_OK'] = $this->getSuccessUrl();
    $request['URL_RETURN_NO'] = $this->getFailureUrl();

    // Данные магазина
    $request['Merchant_ID'] = $this->merchantId;
    $request['Delay'] = self::DELAY_MODE;
    $request['TestMode'] = $this->getTestMode();

    // Данные заказа
    $request['OrderNumber'] = 'S'.$this->order->getId().'_'.date('y');
    $request['OrderAmount'] = $this->order->getAmount();
    $request['OrderCurrency'] = $this->order->getCurrency();
    $request['OrderComment'] = $this->getPaymentDescription();

    // Данные пользователя
    $request['Email'] = $this->order->getUserEmail();
    $request['MobilePhone'] = $this->order->getUserPhone();

    return $request;
  }

  /**
   * @return string Ссылка на страницу успешного оформления платежа
   */
  protected function getSuccessUrl()
  {
    return Yii::app()->controller->createAbsoluteUrl('payment/success');
  }

  /**
   * @return string Ссылка на страницу неудачной оплаты
   */
  protected function getFailureUrl()
  {
    return Yii::app()->controller->createAbsoluteUrl('payment/failure');
  }

  /**
   * @param string $operation
   *
   * @return string
   */
  protected function getPaymentUrl($operation)
  {
    return ($this->getTestMode() ? self::TEST_SYSTEM_URL : self::SYSTEM_URL).$operation;
  }

  /**
   * @return int
   */
  protected function getTestMode()
  {
    return $this->testMode ? 1 : 0;
  }

  /**
   * Получаем данные запроса в зависимости от его типа
   *
   * @param $method
   *
   * @return array
   */
  protected function getRequestData($method)
  {
    return $method === 'POST' ? $_POST : $_GET;
  }

  /**
   * Формируем описание платежа
   * @return string
   */
  protected function getPaymentDescription()
  {
    return Yii::t('template', 'Оплата заказа').' №'.sprintf("%08d", $this->order->getId());
  }

  protected function doRequest($url, array $request)
  {
    $curl = new Curl();
    $curl->setTimeOut();

    if( $result = $curl->post($url, $request) )
    {
      $xml = new SimpleXMLElement($result);
    }
    else
    {
      throw new CException($curl->getLastError());
    }

    return $this->xmlToArray($xml);
  }

  /**
   * Отправляем ответ в платежную систему
   *
   * @param $data
   * @param array $params
   * @param bool $exit
   */
  protected function sendXmlResponse($data, $params, $exit = true)
  {
    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><pushpaymentresult/>');

    foreach($params as $key => $value)
      $xml->addAttribute($key, $value);

    if( !headers_sent() )
      header('Content-type: text/xml');

    $this->data2Xml($xml, $data);
    echo $xml->asXML();

    if( $exit )
    {
      Yii::app()->end();
    }
  }

  /**
   * Проверка подписи данных, полученных от платежной системы
   *
   * @param array $request
   *
   * @throws Exception
   */
  protected function checkSignature(array $request)
  {
    $signature = Arr::get($request, 'checkvalue');
    $params = Arr::extract($request, array('merchant_id', 'ordernumber', 'amount', 'currency', 'orderstate'));
    $code = strtoupper(md5(strtoupper(md5($this->secretKey).md5(implode("", $params)))));

    if( !($signature && $signature === $code) )
    {
      throw new CException(Yii::t('template', 'Невозможно выполнить операцию. Получены неверные данные'));
    }
  }

  /**
   * @param SimpleXMLElement $xml
   * @param array $data
   */
  protected function data2Xml(SimpleXMLElement $xml, array $data)
  {
    foreach($data as $key => $value)
    {
      is_array($value) ? $this->data2Xml($xml->addChild($key), $value) : $xml->addChild($key, $value);
    }
  }

  /**
   * Инициализация платежа для оправки его в платежную систему для получения оплаты
   */
  public function getPayment()
  {
    // TODO: Implement getPayment() method.
  }

  /**
   * Получение статуса платежа у платежной системы
   */
  public function getPaymentStatus()
  {
    // TODO: Implement getPaymentStatus() method.
  }

  /**
   * Уведомление магазина платежной системой о завершении операции клиринга
   */
  public function processCapturePayment()
  {
    // TODO: Implement processCapturePayment() method.
  }

  /**
   * Проверка плетежной системы возможности совершить платеж
   */
  public function processCheckPayment()
  {
    // TODO: Implement processCheckPayment() method.
  }
}
