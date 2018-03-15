<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 */
?>
<div class="order-page">
  <div class="wrapper">
    <h1 class="order-page--caption">
      <?php echo Yii::app()->meta->setHeader('Ваша корзина')?>
    </h1>

    <?php echo $form->renderBegin()?>
      <div class="order-page--container">
        <section class="order-page--content">
          <ul class="order-steps">
            <li>
              <a href="<?php echo $this->createUrl('order/firstStep')?>">
                Выбор товара
              </a>
            </li>
            <li class="is-active">
              <span>Оформление заказа</span>
            </li>
            <li>
              <span>Заказ оформлен</span>
            </li>
          </ul>

          <section class="form--fields">
            <fieldset class="fieldset">
              <div class="fieldset--caption">Доставка</div>
              <?php foreach(array('delivery_type_id', 'address') as $element) {?>
                <?php echo $form->getDeliveryForm()->renderElement($element);?>
              <?php }?>
            </fieldset>

            <fieldset class="fieldset">
              <div class="fieldset--caption">Способ оплаты</div>
              <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
              <?php /*
              <div id="js-platron-block">
                <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
              </div>
              */ ?>
            </fieldset>

            <fieldset class="fieldset">
              <div class="fieldset--caption">Данные для связи</div>
              <?php foreach(array('name', 'phone', 'email') as $element) {?>
                <?php echo $form->renderElement($element);?>
              <?php }?>
            </fieldset>

            <?php /*
            <fieldset class="fieldset">
              <?php echo $form->renderElement('comment');?>
            </fieldset>
            */ ?>
          </section>
        </section>

        <aside class="order-page--aside">
          <div class="order-page--aside-caption">Ваш заказ</div>
          <div class="order-page--aside-price">
            <div class="order-page--aside-price-label">Стоимость товаров:</div>
            <div class="order-page--aside-price-value">
              <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency">руб</span>')?>
            </div>
          </div>
          <div class="order-page--aside-price">
            <div class="order-page--aside-price-label">Стоимость доставки:</div>
            <div class="order-page--aside-price-value">
              650 руб
            </div>
          </div>
          <div class="order-page--aside-price order-page--aside-price_total">
            <div class="order-page--aside-price-label">Итого:</div>
            <div class="order-page--aside-price-value">
              <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency">руб</span>')?>
            </div>
          </div>
          <?php echo $form->renderButtons()?>
        </aside>
      </div>
    <?php echo $form->renderEnd()?>
  </div>
</div>
