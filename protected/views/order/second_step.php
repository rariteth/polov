<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 * @var string $deliveryJsonData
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
          <a href="<?php echo $this->createUrl('order/firstStep')?>">
            Шаг 1. Выбор товара
          </a>
        </li>
        <li class="item is-active">
          <span>Шаг 2. Выбор способа оплаты и доставки</span>
        </li>
      </ul>
      </ul>
    </div>
  </div>

  <div class="wrapper">
    <div class="order-page--content">

      <div class="order-page--container">
        <div class="order-page--form-container">
          <?php echo $form->renderBegin()?>

            <section class="form--fields">
              <?php foreach(array('name', 'phone', 'email') as $element) {?>
                <?php echo $form->renderElement($element);?>
              <?php }?>

              <div class="fieldset--caption fieldset--caption_radio-caption">Выберите способ доставки</div>
              <?php foreach(array('delivery_type_id', 'address') as $element) {?>
                <?php echo $form->getDeliveryForm()->renderElement($element);?>
              <?php }?>


              <?php /*
              <div class="fieldset--caption">Выберите способ оплаты</div>
              <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
              <div id="js-platron-block">
                <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
              </div>
              */ ?>

              <?php /*
              <div class="form-row">
                <div class="form-field">
                  <textarea class="inp" placeholder="Адрес доставки" rows="3"></textarea>
                </div>
              </div>
              */ ?>

              <?php echo $form->renderElement('comment');?>
            </section>

            <div class="form-row">
              <div class="order-form--price">
                <span class="order-form--price-label">Стоимость вашей покупки:</span>
                <span class="order-form--price-value">
                  <?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency"><span>₽</span></span>')?>
                </span>
              </div>

              <?php /*
                <div class="order-page--footer-price js-delivery-block" style="display: none;">
                  <div class="order-page--footer-price-label">Стоимость доставки:</div>
                  <div class="order-page--footer-price-value">
                    <span class="js-delivery-price">
                      <?php if( $deliveryInformation->isValid() ) {?>
                        <?php echo PriceHelper::price($deliveryInformation->getDeliveryPrice());?> <span class="currency"><span>₽</span></span>
                      <?php }?>
                    </span>
                  </div>
                </div>
              */ ?>

              <?php /*
              <div class="order-page--footer-price order-page--footer-price_total">
                <div class="order-page--footer-price-label">Итого:</div>
                <div class="order-page--footer-price-value" >
                  <span class="js-total-price" data-price="<?php echo floatval($this->basket->getSumTotal());?>"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="currency"><span>₽</span></span>')?></span>
                </div>
              </div>
              */ ?>
            </div>

            <div class="form-submit">
              <?php echo $form->renderButtons()?>
            </div>

          <?php echo $form->renderEnd()?>

          <div class="order-page--discount-block">
            Получив заказ, менеджер<br> предложит Вам доп. скидку!
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php $this->renderPartial('_form_script', $_data_);?>
