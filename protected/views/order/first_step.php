<?php
/**
 * @var OrderController $this
 * @var array $_data_
 * @var string $deliveryJsonData
 */
?>
<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderOverride('_breadcrumbs');?>
  </div>

  <h1 class="h1 bb"><?php echo Yii::app()->meta->setHeader('Ваша корзина')?></h1>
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
              'dataProvider'=> new FArrayDataProvider($this->basket->collection->getIterator(), array('pagination' => false)),
            ));
          ?>
        </div>
        <?php $this->renderPartial('first_step_elements/_gifts', $_data_);?>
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
          <?php if( ViewHelper::getBasketGiftList() ) {?>
            <tr>
              <td class="gifts-label"><div><span>Подарки!</span><span>на сумму</span></div></td>
              <td class="bb"><?php echo PriceHelper::price(ViewHelper::getBasketGiftSum(), ' руб.');?></td>
            </tr>
          <?php }?>
          <tr class="js-delivery-block">
            <td>Доставка:</td>
            <td class="bb"><span class="js-delivery-price"></span></td>
          </tr>
          <tr class="total-row">
            <td class="s28 medium">Итого</td>
            <td class="s28 medium"><span class="js-total-price" data-price="<?php echo $this->basket->getSum()?>"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></span></td>
          </tr>
        </table>

        <div class="not-mobile">
          <div class="normal-m">
            <div class="s16 medium">
              Для оформления заказа заполните:
            </div>
            <div class="basket-checked-steps">
              <div class="step js-status-tick phone" data-target-id="Order_phone"><a class="js-scroll-to" href="#phone-number">Номер телефона</a></div>
              <div class="step js-status-tick address" data-target-id="OrderDelivery_address"><a class="js-scroll-to" href="#delivery">Адрес</a></div>
            </div>
          </div>

          <div class="submit-block">
            <a href="#" class="btn dark-gray-btn h33btn p30btn s19 medium js-fake-order-submit">Оформить заказ</a>
          </div>
        </div>

        <script language="JavaScript">

          var deliveryData = <?php echo $deliveryJsonData;?>;

          var deliverListPriceUpdate = function() {

            for(var i in deliveryData)
            {
              if( !deliveryData.hasOwnProperty(i) )
                continue;

              var deliveryListElement = $('.js-delivery-price-' + i);
              if( deliveryListElement.length == 0 )
                continue;

              if( deliveryData[i].freeDelivery )
                deliveryListElement.text('Бесплатно');
              else if( deliveryData[i].freeDeliveryPrice > 0 )
                deliveryListElement.text(deliveryData[i].freeDeliveryPrice + ' руб.');
              else
                deliveryListElement.text('');
            }
          };

          window.validatePopup = function() {
            selfDeliveryConst = '<?php echo OrderDeliveryType::SELF_DELIVERY?>';

            if( $('.basket-second-step').length == 0 )
              return;

            if( $('#Order_phone').val().length > 0 )
              $('.js-status-tick.phone').addClass('active');
            else
              $('.js-status-tick.phone').removeClass('active');

            if( $('#OrderDelivery_address').val().length > 0 )
              $('.js-status-tick.address').addClass('active');
            else
              $('.js-status-tick.address').removeClass('active');

            var delivery = $('[name=OrderDelivery\\[delivery_type_id\\]]:checked');

            if( delivery.length == 0 || delivery.val() == selfDeliveryConst )
              $('.js-status-tick.address').hide();
            else
              $('.js-status-tick.address').show();

            if( $('.js-status-tick:visible').length == $('.js-status-tick.active').length )
              $('.js-fake-order-submit').removeClass('dark-gray-btn').addClass('green-btn');
            else
              $('.js-fake-order-submit').removeClass('green-btn').addClass('dark-gray-btn');
          };

          window.initBasketScript = function() {
            window.initBasketRight();

            $(function() {
              $('.js-fake-order-submit').on('click', function(e) {
                e.preventDefault();
                $('.js-order-submit-button').trigger('click');
              });

              $('#Order_phone, #OrderDelivery_address').on('change', function(){
                validatePopup();
              });

              validatePopup();
            });

            window.deliverListPriceUpdate();
          };

          document.addEventListener('DOMContentLoaded', function() {

            $(document).on('afterReplaceWith', function() {
              window.initBasketScript();
              $(window).trigger('scroll.basket-float');
            });

            $(document).trigger('afterReplaceWith');
          });
        </script>
      </div>
    </div>
  </div>
</div>
