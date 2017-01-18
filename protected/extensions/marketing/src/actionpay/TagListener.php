<?php
namespace argilla\marketing\actionpay;

use \Yii;
use League\Event\AbstractListener;
use League\Event\EventInterface;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class TagListener extends AbstractListener
{
  /** @var  APRT */
  private $aprt;

  public function handle(EventInterface $event, $param = null)
  {
    if(!isset(Yii::app()->request->cookies['actionpay'])) {
      return false;
    }

    $this->aprt = new APRT();

    /** @var \FController $controller */
    $controller = $param->sender;

    switch($controller->route)
    {
      case 'index/index':
        $this->eventIndexPage();
        break;
      case 'product/one':
        $this->eventProductPage($param->params['data']['model']);
        break;
      case 'order/firstStep':
        $this->eventOrderPage($controller->basket->collection);
        break;
      case 'order/thirdStep':
        $this->eventOrderSuccess($param->params['data']['order']);
        break;
    }
  }

  protected function eventIndexPage()
  {

    $data = ['pageType' => APRT::PAGETYPE_MAIN];
    Yii::app()->controller->marketingTags['actionpay'] = $this->getCode($data);
  }


  protected function eventProductPage(\Product $model)
  {
    $data = [
      'pageType' => APRT::PAGETYPE_PRODUCT,
      'currentCategory' => [
        'id' => $model->type->id,
        'name' => $model->type->name,
      ],
      'currentProduct' => [
        'id' => $model->id,
        'name' => $model->getName(),
        'price' => $model->getPrice(),
      ],
    ];
    Yii::app()->controller->marketingTags['actionpay'] = $this->getCode($data);
  }

  protected function eventOrderPage(\argilla\collection\components\FCollection $collection)
  {
    $items = [];
    foreach($collection->getIterator() as $item) {
      $items[] = [
        'id' => $item->id,
        'name' => $item->getName(),
        'price' => $item->getPrice(),
        'quantity' => $item->collectionAmount,
      ];
    }

    $data = [
      'pageType' => APRT::PAGETYPE_BASKET,
      'basketProducts' => $items,
    ];

    Yii::app()->controller->marketingTags['actionpay'] = $this->getCode($data);
  }

  protected function eventOrderSuccess(\Order $order)
  {
    $items = array_reduce($order->products, function($items, $product) {
      $items[] = [
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => $product->count,
      ];
      return $items;
    }, []);

    $data = [
      'pageType' => APRT::PAGETYPE_THANKYOU,
      'purchasedProducts' => $items,
      'orderInfo' => [
        'id' => $order->id,
        'totalPrice' => $order->sum,
      ],
    ];

    Yii::app()->controller->marketingTags['actionpay'] = $this->getCode($data);
    $cookie = Yii::app()->request->cookies['actionpay'];
    Yii::app()->controller->marketingTags['actionpay-pixel'] = $this->aprt->getTrackingCode($cookie->value, $order->id, $order->sum);
  }

  protected function getCode($data)
  {
    return implode(PHP_EOL, [
      $this->aprt->getAprtCode(),
      $this->aprt->getAprtDataCode($data),
    ]) . PHP_EOL;
  }
}