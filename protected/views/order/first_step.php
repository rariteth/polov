<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="order-page">
  <div class="order-page__wrapper wrapper">
    <h1 class="order-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Корзина')?>
    </h1>

    <button class="mobile-back-link js-history-back only-small-mobile">Назад</button>

    <ul class="order-page__steps">
      <li class="step step--active"></li>
      <li class="step"><a href="<?php echo $this->createUrl('order/secondStep')?>"></a></li>
      <li class="step"></li>
    </ul>

    <div class="order-page__content" id="<?php echo OrderController::AJAX_BLOCK_ID;?>">
      <?php
      $this->widget('FListView', [
        'tagName' => null,
        'itemView' => 'products/_product_block',
        'template' => $this->renderPartial('products/_products', $_data_, true),
        'dataProvider'=> new FArrayDataProvider($this->basket->collection, array('pagination' => false)),
      ]);
      ?>

      <div class="order-page__footer">

        <?php /* $this->widget('ReturnButtonWidget', array(
          'text' => 'Продолжить покупки',
          'htmlOptions' => array('class' => 'order-page--back-link')
        )) */ ?>

        <div class="order-page__gifts">
          <div class="order-page__gifts-caption">Ваш подарок</div>
          <div class="order-page__gifts-list gifts-list">
            <a class="item" href="" target="_blank">
              <div class="item__image">
                <img src="/f/gift-1.jpg" alt="">
              </div>
              <div class="item__content">
                <div class="item__name">
                  Клей Titebond II Premium столярный 118 мл 5002
                </div>
                <div class="item__price-block">
                  <div class="item__old-price">1 999 руб.</div>
                  <div class="item__price">Бесплатно</div>
                </div>
              </div>
              <?php // <div class="item__amount">x2</div> ?>
            </a>
            <a class="item" href="" target="_blank">
              <div class="item__image">
                <img src="/f/gift-2.jpg" alt="">
              </div>
              <div class="item__content">
                <div class="item__name">
                  Кисть малярная плоская Kubis 75 мм
                </div>
                <div class="item__price-block">
                  <div class="item__old-price">999 руб.</div>
                  <div class="item__price">Бесплатно</div>
                </div>
              </div>
            </a>
          </div>
          <div class="order-page__gifts-hint">
            Необходимое количество рассчитает менеджер магазина при&nbsp;подтверждении заказа.
          </div>
        </div>

        <div class="order-page__summary">
          <table class="order-page__summary-table">
            <tr>
              <th>Количество товара</th>
              <td><?php echo $this->basket->count();?></td>
            </tr>
            <tr>
              <th>Ваша скидка</th>
              <td>3 998 руб.</td>
            </tr>
            <tr class="order-page__summary-promocode">
              <th>Применить промокод</th>
              <td>
                <div class="order-page__summary-promocode-form">
                  <input class="inp" type="text" placeholder="Введите промокод">
                  <button class="btn"></button>
                </div>
              </td>
            </tr>
            <tr class="order-page__summary-total">
              <th>Итого:</th>
              <td><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
            </tr>
          </table>
          <button class="order-page__summary-submit">Оформить заказ</button>
        </div>

      </div>
    </div>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>
