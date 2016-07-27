<?php
/**
 * @var OrderController $this
 * @var array $_data_
 */
?>
<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderOverride('_breadcrumbs');?>
  </div>

  <h1 class="h1 bb"><?php echo Yii::app()->meta->setHeader('Корзина')?></h1>
</div>

<div class="relative">
  <div class="light-gray-body basket-first-step relative">
    <div class="wrapper">
      <div class="basket-left-col">
        <div class="normal-m">
          <?php
            $this->widget('FListView', array(
              'tagName' => null,
              'itemView' => 'products/_product_block',
              'template' => $this->renderPartial('products/_products', $_data_, true),
              'dataProvider'=> new FArrayDataProvider($this->basket, array('pagination' => false)),
            ));
          ?>
        </div>

        <?php // $this->renderPartial('first_step_elements/_gifts', $_data_);?>
      </div>
    </div>
  </div>


  <div class="basket-right-panel-wrapper js-basket-right">
    <div class="wrapper relative">
      <div class="basket-right-panel">
        <div class="h1 s28 bb half-m">Ваш заказ:</div>

        <table class="half-m mobile-m0">
          <?php if( ViewHelper::getBasketSumWithoutDiscount() > $this->basket->getSumTotal() ) {?>
            <tr>
              <td>Заказ без скидки:</td>
              <td class="bb"><?php echo PriceHelper::price(ViewHelper::getBasketSumWithoutDiscount(), ' руб.');?></td>
            </tr>
            <tr>
              <td>Вы сэкономили</td>
              <td class="green bb"><?php echo PriceHelper::price(ViewHelper::getBasketSumWithoutDiscount() - $this->basket->getSumTotal(), ' руб.')?></td>
            </tr>
          <?php }?>
          <?php if( $servicesSum = ViewHelper::getBasketServicesSum() ) {?>
            <tr>
              <td>Услуги:</td>
              <td class="bb"><?php echo PriceHelper::price($servicesSum, ' руб.');?></td>
            </tr>
          <?php }?>
          <?php /*
          <tr>
            <td class="gifts-label"><div><span>Подарки!</span><span>на сумму</span></div></td>
            <td class="bb">500 руб.</td>
          </tr>
          */?>
          <tr class="total-row">
            <td class="s28 medium">Итого</td>
            <td class="s28 medium"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
          </tr>
        </table>

        <div class="not-mobile">
          <div class="normal-m">
            <div class="s16 medium">
              Для оформления заказа заполните:
            </div>
            <div class="basket-checked-steps">
              <div class="step js-status-tick" data-target-id="Order_phone"><a class="js-scroll-to" href="#phone-number">Номер телефона</a></div>
              <div class="step js-status-tick" data-target-id="ytOrderDelivery_delivery_type_id"><a class="js-scroll-to" href="#delivery">Вариант доставки</a></div>
              <div class="step js-status-tick address" data-target-id="OrderDelivery_address"><a class="js-scroll-to" href="#delivery">Адрес</a></div>
              <div class="step js-status-tick" data-target-id="ytOrderPayment_payment_type_id"><a class="js-scroll-to" href="#payment">Вариант оплаты</a></div>
              <div class="step js-status-tick" data-target-id="Order_agreementConfirmed"><a class="js-scroll-to" href="#terms">Ознакомиться с соглашением</a></div>
            </div>
          </div>

          <div class="submit-block">
            <a href="#" class="btn dark-gray-btn h33btn p30btn s19 medium js-fake-order-submit">Оформить заказ</a>
          </div>
        </div>

        <script language="JavaScript">
          document.addEventListener('DOMContentLoaded', function() {
            $(function() {
              $('.js-fake-order-submit').on('click', function(e) {
                e.preventDefault();
                $('.js-order-submit-button').trigger('click');
              });
            });
          });
        </script>
      </div>
    </div>
  </div>
</div>