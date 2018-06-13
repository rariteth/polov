<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="order-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="order-page--caption">
    <span><?php echo Yii::app()->meta->setHeader('Корзина')?></span>
  </h1>

  <div class="order-steps-container">
    <div class="wrapper">
      <ul class="order-steps">
        <li class="item is-active">
          <span>Шаг 1. Выбор товара</span>
        </li>
        <li class="item">
          <a href="<?php echo $this->createUrl('order/secondStep')?>">
            Шаг 2. Выбор способа оплаты и доставки
          </a>
        </li>
      </ul>
    </div>
  </div>

  <div class="wrapper">
    <div class="order-page--content">
      <?php
      $this->widget('FListView', [
        'tagName' => null,
        'itemView' => 'products/_product_block',
        'template' => $this->renderPartial('products/_products', $_data_, true),
        'dataProvider'=> new FArrayDataProvider($this->basket->collection, array('pagination' => false)),
      ]);
      ?>

      <div class="order-page--footer">
        <?php $this->widget('ReturnButtonWidget', array(
          'text' => 'Продолжить покупки',
          'htmlOptions' => array('class' => 'order-page--back-link')
        ))?>

        <div class="order-page--group text-right">
          <div class="order-page--footer-price">
            <div class="order-page--footer-price-label">Стоимость выбранных товаров:</div>
            <div class="order-page--footer-price-value">
              <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency"><span>₽</span></span>')?>
            </div>
          </div>
          <div class="order-page--footer-group">
            <div class="order-page--discount-block">
              Получив заказ, менеджер<br> предложит Вам доп. скидку!
            </div>
            <a href="<?php echo $this->createUrl('order/secondStep')?>" class="order-page--footer-button">
              Оформить заказ
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
