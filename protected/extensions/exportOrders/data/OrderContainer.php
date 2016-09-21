<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.models.order.Order');

class OrderContainer
{
  public $dateFormat = "Y-m-d";

  public $timeFormat = "H:i:s";

  public $operation = 'Заказ товара';

  public $roleSeller = 'Продавец';

  public $roleBuyer = 'Покупатель';

  public $currency = 'руб';

  public $currencyIndex = 1;

  public $id;

  public $number;

  public $userId;

  public $name;

  public $email;

  public $phone;

  public $address;

  public $userComment;

  public $type;

  public $sum;

  public $date;

  public $time;

  public $comment;

  public $idPayment = 'false';

  public $idDelivery = 'false';

  public $idCanceled = 'false';

  public $idFinished = 'false';

  public $status = '[N] Ожидает согласования';

  public $statusId = 'N';

  public $changeStatusDate; // '01.09.2015 19:12:49';

  public $site = '[s1] Sportiv';

  public $deliveryType = 'Самовывоз';

  public $deliveryCode = '';

  public $deliveryAddress = '';

  public $paymentType = 'Наличные';

  public $paymentTypeId = 1;

  /**
   * @var OrderProductContainer[]
   */
  public $products = [];

  protected $fastOrder;

  public function __construct(array $data)
  {
    $this->setOrderAttributes($data);
  }

  public function setProducts($productsData)
  {
    foreach($productsData as $product)
    {
      $productContainer = new OrderProductContainer($product);
      $this->products[$product['id']] = $productContainer;
    }
  }

  public function setProductHistories($productsData)
  {
    foreach($this->products as $orderProductId => $productContainer)
    {
      $productContainer->setExtendedData($productsData[$orderProductId]);
    }
  }

  public function setDeliveryData(&$deliveryData, &$deliveryTypeData)
  {
    if( !isset($deliveryData[$this->id]) )
      return;

    if( !($type = Arr::get($deliveryTypeData, $deliveryData[$this->id]['delivery_type_id'])) )
      return;

    $this->deliveryType = $type['name'];
    $this->deliveryCode = '';
    $this->deliveryAddress = $this->address;
  }

  public function setPaymentData(&$paymentData, &$paymentTypeData)
  {
    if( !isset($paymentData[$this->id]) )
      return;

    if( !($type = Arr::get($paymentTypeData, $paymentData[$this->id]['payment_type_id'])) )
      return;

    $this->paymentType = $type['1c_name'];
    $this->paymentTypeId = $type['1c_id'];
  }

  public function isFastOrder()
  {
    return $this->fastOrder;
  }

  protected function setOrderAttributes(array $data)
  {
    $this->id = $data['id'];
    $this->userId = $data['user_id'];
    $this->number = $data['id'].'_'.date("y", strtotime($data['date_create']));;


    $this->name = $data['name'];
    $this->email = $data['email'];
    $this->phone = $data['phone'];
    $this->userComment = $data['comment'];
    $this->date = date($this->dateFormat, strtotime($data['date_create']));
    $this->time = date($this->timeFormat, strtotime($data['date_create']));
    $this->address = $data['address'];
    $this->comment = $data['order_comment'];

    $this->sum = $data['sum'];

    $this->fastOrder = $data['type'] == Order::TYPE_FAST;

    $this->changeStatusDate = date('d.m.Y H:i:s', strtotime($data['date_create']));
  }
}