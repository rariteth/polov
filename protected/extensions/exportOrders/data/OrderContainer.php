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
  const ORDER_PREFIX = 'S';

  public $dateFormat = "Y-m-d";

  public $timeFormat = "H:i:s";

  public $operation = 'Заказ товара';

  public $roleSeller = 'Продавец';

  public $currency = 'руб';

  public $currencyIndex = 1;

  public $id;

  public $number;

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

  public $deliveryType = '';

  public $deliveryCode = '';

  public $deliveryAddress = '';

  public $paymentType = 'Наличные';

  public $paymentTypeId = 1;

  /**
   * @var OrderProductContainer[]
   */
  public $products = [];

  /**
   * @var OrderProductContainer[]
   */
  public $gifts = [];

  protected $fastOrder;

  /**
   * @var Contractor
   */
  protected $contractor;

  protected $promoCode = '';

  protected $operatorCode = '';

  public function __construct(array $data)
  {
    $this->setOrderAttributes($data);
    $this->contractor = new Contractor($data);
  }

  public function setProducts($productsData)
  {
    foreach($productsData as $product)
    {
      $productContainer = new OrderProductContainer($product);
      $this->products[$product['id']] = $productContainer;
    }
  }

  public function setGifts($productsData, $allGifts)
  {
    foreach($productsData as $product)
    {
      if( !isset($allGifts[$product['id']]) )
        continue;

      foreach($allGifts[$product['id']] as $gift)
      {
        $gift['price'] = 1;
        $gift['sum'] = 1;
        $gift['count'] = 1;
        if( !isset($this->gifts[$gift['id']]) )
        {
          $productContainer = new OrderProductContainer($gift);
          $productContainer->setExtendedData(['external_id' => $gift['sync_id']]);
          $this->gifts[$gift['id']] = $productContainer;
        }
        else
        {
          $this->gifts[$gift['id']]->count += 1;
        }

        $this->products[$product['id']]->price -= 1;
        $this->products[$product['id']]->sum -= 1;
      }
    }
  }

  public function addGift($gift, $productId)
  {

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

    $converter = new DeliveryDataProcessor($deliveryData[$this->id], $deliveryTypeData);

    $this->deliveryType = $converter->getName();
    $this->deliveryCode = '';
    $this->deliveryAddress = $deliveryData[$this->id]['address'];

    if( $deliveryProduct = $converter->getProduct() )
    {
      $this->setProducts(['delivery' => $deliveryProduct]);
    }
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

  public function getContractor()
  {
    return $this->contractor;
  }

  public function setPromoCode($promoCode = '')
  {
    $this->promoCode = $promoCode;
  }

  public function getPromoCode()
  {
    return $this->promoCode;
  }

  public function setOperatorCode($operatorCode = '')
  {
    $this->operatorCode = $operatorCode;
  }

  public function getOperatorCode()
  {
    return $this->operatorCode;
  }

  protected function setOrderAttributes(array $data)
  {
    $date = DateTime::createFromFormat('Y-m-d H:i:s', $data['date_create']);

    $this->id = $data['id'];
    $this->number = self::ORDER_PREFIX.$data['id'].$date->format('_y');
    $this->date = $date->format($this->dateFormat);
    $this->time = $date->format($this->timeFormat);
    $this->userComment = $data['comment'];
    $this->comment = $data['order_comment'];

    $this->sum = $data['sum'];
    $this->fastOrder = $data['type'] == Order::TYPE_FAST;
    $this->changeStatusDate = $date->format('d.m.Y H:i:s');
  }
}