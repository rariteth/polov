<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */

class Admitad extends CComponent
{
  public function onBeforeIndexRender(CEvent $event)
  {
    Yii::app()->clientScript->registerScript('admitad-index', '
      window._retag = window._retag || [];
      window._retag.push({code: "9ce8886cc3", level: 0});
    ', CClientScript::POS_BEGIN);

    $this->load();
  }

  public function onBeforeProductSectionRender(CEvent $event)
  {
    /**
     * @var ProductSection $model
     */
    $model = $event->params['data']['model'];

    Yii::app()->clientScript->registerScript('admitad-product-section', '
      window.ad_category = "'.$model->bitrix_id.'";   // required
      window._retag = window._retag || [];
      window._retag.push({code: "9ce8886cc2", level: 1});
    ', CClientScript::POS_BEGIN);

    $this->load();
  }

  public function onBeforeProductOneRender(CEvent $event)
  {
    /**
     * @var Product $model
     */
    $model = $event->params['data']['model'];

    $product = array(
      'id' => $model->id,
      'vendor' => $model->category->name,
      'price' => $model->getPrice(),
      'url' => $model->getUrl(),
      'picture' => $model->getImage(),
      'name' => $model->getHeader(),
      'category' => $model->section->id,
    );

    Yii::app()->clientScript->registerScript('admitad-product-one', '
      window.ad_product = '.CJavaScript::jsonEncode($product).';
      window._retag = window._retag || [];
      window._retag.push({code: "9ce8886cc1", level: 2});
    ', CClientScript::POS_BEGIN);

    $this->load();
  }

  public function onBeforeBasketFirstStep(CEvent $event)
  {
    $products = [];
    foreach(Yii::app()->controller->basket as $product)
      $products[] = ['id' => $product->id, 'number' => $product->collectionAmount];

    Yii::app()->clientScript->registerScript('admitad-first-step', '
      window.ad_products = '.CJavaScript::jsonEncode($products).';
      window._retag = window._retag || [];
      window._retag.push({code: "9ce8886cc0", level: 3});
    ', CClientScript::POS_BEGIN);

    $this->load();
  }

  public function onBeforeThirdStepRender(CEvent $event)
  {
    /**
     * @var Order $order
     */
    $products = [];
    $order = $event->params['data']['order'];

    foreach($order->products as $product)
      $products[] = ['id' => $product->id, 'number' => $product->count];

    Yii::app()->clientScript->registerScript('admitad-third-step', '
      window.ad_order = "'.$order->id.'";    // required
      window.ad_amount = "'.$order->getTotalSum().'";
      window.ad_products = '.CJavaScript::jsonEncode($products).';
      window._retag = window._retag || [];
      window._retag.push({code: "9ce8886cdf", level: 4});
    ', CClientScript::POS_BEGIN);

    $this->load();
  }

  private function load()
  {
    Yii::app()->clientScript->registerScript('admitad-init', '
      (function () {
          var id = "admitad-retag";
          if (document.getElementById(id)) {return;}
          var s = document.createElement("script");
          s.async = true; s.id = id;
          var r = (new Date).getDate();
          s.src = (document.location.protocol == "https:" ? "https:" : "http:") + "//cdn.lenmit.com/static/js/retag.min.js?r="+r;
          var a = document.getElementsByTagName("script")[0]
          a.parentNode.insertBefore(s, a);
      })();
    ', CClientScript::POS_BEGIN);
  }
}