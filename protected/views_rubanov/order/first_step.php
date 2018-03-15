<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="order-page">
  <div class="wrapper">
    <h1 class="order-page--caption">
      <?php echo Yii::app()->meta->setHeader('Ваша корзина')?>
    </h1>

    <div class="order-page--container">
      <section class="order-page--content">
        <ul class="order-steps">
          <li class="is-active">
            <span>Выбор товара</span>
          </li>
          <li>
            <a href="<?php echo $this->createUrl('order/secondStep')?>">
              Оформление заказа
            </a>
          </li>
          <li>
            <span>Заказ оформлен</span>
          </li>
        </ul>

        <?php
          $this->widget('FListView', array(
            'tagName' => null,
            'itemView' => 'products/_product_block',
            'template' => $this->renderPartial('products/_products', $_data_, true),
            'dataProvider'=> new FArrayDataProvider($this->basket, array('pagination' => false)),
          ));
        ?>

        <div class="order-page--footer">
          <?php $this->widget('ReturnButtonWidget', array(
            'text' => 'Продолжить покупки',
            'htmlOptions' => array('class' => 'order-page--back-button')
          ))?>
        </div>
      </section>

      <aside class="order-page--aside">
        <div class="order-page--aside-caption">Ваш заказ</div>
        <div class="order-page--aside-price order-page--aside-price_total">
          <div class="order-page--aside-price-label">Итого:</div>
          <div class="order-page--aside-price-value">
            <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency">руб</span>')?>
          </div>
        </div>
        <a href="<?php echo $this->createUrl('order/secondStep')?>" class="order-page--aside-button">
          Оформить заказ
        </a>
      </aside>
    </div>
  </div>
</div>
