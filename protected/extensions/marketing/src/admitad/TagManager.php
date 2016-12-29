<?php
namespace argilla\marketing\admitad;

use Yii;
use ProductOffer;
use Product;
use SportivHelper;
use CJSON;
use CHtml;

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
    if(!isset(Yii::app()->request->cookies['admitad_uid']))
      return false;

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

    $count = count($order->products);
    $positions = array_reduce($order->products, function($positions, $item) use ($count)
    {
      /** @var \OrderProduct $item */
      $owner = $item->history->getOwner();
      $product = $owner instanceof ProductOffer ? $owner->product : $owner;
      if(!($product instanceof Product))
        return $positions;

      $isVeloBike = isset($product->section->id) ? SportivHelper::SECTION_ID_BIKE == $product->section->id : false;

      $positions[] = [
        'uid' => (string) Yii::app()->request->cookies['admitad_uid'],
        'tariff_code' => $isVeloBike ? 1 : 2,
        'order_id' => $item->order_id,
        'position_id' => count($positions) + 1,
        'currency_code' => 'RUB',
        'position_count' => $count,
        'price' => $item->price,
        'quantity' => $item->count,
        'product_id' => $item->history->id,
        'payment_type' => 'sale'
      ];
      return $positions;
    }, []);

    $noscript = [];
    $javaScript = "
      w._admitadPixel = {
        response_type: 'img',     // 'script' or 'img'. Default: 'img'
        action_code: '1',
        campaign_code: '6552f201b8'
      };
      w._admitadPositions = w._admitadPositions || [];
    ";

    foreach($positions as $position)
    {
      $javaScript .= "w._admitadPositions.push(".CJSON::encode($position).");" . PHP_EOL;

      $src = array_merge($position, ['response_type' => 'img', 'action_code' => '1', 'campaign_code' => '6552f201b8']);
      $src = "//ad.admitad.com/r?" . http_build_query($src);
      $noscript[] = CHtml::image($src, null, ['width' => 1, 'height' => 1, 'style' => 'display: none;']);
    }

    $javaScript .= "
      var id = '_admitad-pixel';
      if (d.getElementById(id)) { return; }
      var s = d.createElement('script');
      s.id = id;
      var r = (new Date).getTime();
      var protocol = (d.location.protocol === 'https:' ? 'https:' : 'http:');
      s.src = protocol + '//cdn.asbmit.com/static/js/pixel.min.js?r=' + r;
      var head = d.getElementsByTagName('head')[0];
      head.appendChild(s);
    ";

    $tag = "<script type='text/javascript'>" . PHP_EOL. "(function(d, w){".$javaScript."})(document, window);" . PHP_EOL . "</script>" . PHP_EOL;
    $tag .= "<noscript>" . PHP_EOL . join(PHP_EOL, $noscript) . PHP_EOL . "</noscript>";

    Yii::app()->controller->marketingTags['admitad-pixel'] = $tag;
  }
}