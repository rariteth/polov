<?php
namespace argilla\marketing\kelko;


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class TagManager extends \League\Event\AbstractListener
{

  /**
   * @param \League\Event\EventInterface $event
   * @param \CEvent $param
   */
  public function handle(\League\Event\EventInterface $event, $param = null)
  {
    /** @var \FController $controller */
    $controller = $param->sender;
    switch($controller->route)
    {
      case 'order/thirdStep':
        $this->eventOrderSuccess($param);
        break;
    }
  }

  /**
   * Страница успешного оформления заказа
   * @param \CEvent $event
   */
  public function eventOrderSuccess(\CEvent $event)
  {
    /** @var \Order $order*/
    $order = $event->params['data']['order'];

    $positions = array_reduce($order->products, function($positions, $item)
    {
      /** @var \OrderProduct $item */
      $positions[] = [
        'productname' => $item->name,
        'productid' => $item->history->id,
        'quantity' => $item->count,
        'price' => $item->price,
      ];
      return $positions;
    }, []);

    $_kkstrack = \CJSON::encode([
      'merchantInfo' => [
        'country' => "RU",
        'merchantId' => "15355113",
      ],
      'orderValue' => $order->totalSum,
      'orderId' => $order->id,
      'basket' => $positions,
    ]);
    $_kkstrack = "var _kkstrack = " . $_kkstrack . ";";

    $javaScript = "
<script type=\"text/javascript\">
  {$_kkstrack}
  (function() {
      var s = document.createElement('script');
      s.type = 'text/javascript';
      s.async = true;
      s.src = 'https://s.kk-resources.com/ks.js';
      var x = document.getElementsByTagName('script')[0];
      x.parentNode.insertBefore(s, x);
    })();
</script>
    ";
    \Yii::app()->controller->marketingTags['kelko-script'] = $javaScript;
  }

}