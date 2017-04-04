<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 */
?>

<div class="no-overflow">
  <div class="wrapper wide">
    <?php $this->renderOverride('_breadcrumbs');?>

    <div class="basket--group">
      <section class="basket--content">
        <div class="basket--header">
          <h1 class="h1 light"><?php echo Yii::app()->meta->setHeader('Ваша корзина')?></h1>

          <ul class="basket--steps">
            <li>
              <a href="<?php echo $this->createUrl('order/firstStep')?>">
                Шаг 1: Выбор товара
              </a>
            </li>
            <li class="active">
              <span>Шаг 2: Выбор способа оплаты и доставки</span>
            </li>
            <li>
              <span>Заказ оформлен</span>
            </li>
          </ul>
        </div>

        <?php echo $form->renderBegin()?>

          <fieldset>
            <div class="h3">Личные данные</div>
            <?php foreach(array('name', 'phone', 'email', 'comment') as $element) {?>
               <?php echo $form->renderElement($element);?>
            <?php }?>
          </fieldset>

          <fieldset>
            <div class="h3">Способы доставки</div>
            <?php foreach(array('delivery_type_id', 'address') as $element) {?>
              <?php echo $form->getDeliveryForm()->renderElement($element);?>
            <?php }?>
          </fieldset>

          <fieldset>
            <div class="h3">Способы оплаты</div>
            <?php /*
            <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
            <div id="js-platron-block">
              <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
            </div>
            */ ?>
            <div class="form-row radio-form-row">
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="order-payment" />
                  Наличными
                  <a href="#" class="label-hint"></a>
                </label>
              </div>
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="order-payment" />
                  Банковской картой
                  <a href="#" class="label-hint"></a>
                </label>
              </div>
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="order-payment" />
                  Банковский перевод
                  <a href="#" class="label-hint"></a>
                </label>
              </div>
              <div class="radio-item">
                <label class="radio js-radio">
                  <input type="radio" name="order-payment" />
                  Электронные деньги
                  <img src="/i/order-pay-yandex.png" alt="" />
                  <img src="/i/order-pay-webmoney.png" alt="" />
                  <img src="/i/order-pay-qiwi.png" alt="" />
                </label>
              </div>
            </div>
          </fieldset>

          <div class="order-form--sum">
            <?php /*
            <div class="s13 grey" id="js-minimal-price-block" style="display: none" >
              <span class="s18 bb uppercase black label">Минимальная сумма заказа:</span>
              <span class="s30 bb black" id="js-minimal-price"></span>
            </div>
            <div class="s13 grey" id="js-delivery-block" style="display: none">
              <span class="s18 bb uppercase black label">Стоимость доставки:</span>
              <span class="s30 bb black" id="js-delivery-price"></span>
            </div>
            */ ?>

            Стоимость вашей покупки: <span id="js-total-price" data-price="<?php echo floatval($this->basket->getSumTotal());?>"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></span>
          </div>

          <div class="form-submit">
            <?php echo $form->renderButtons()?>
          </div>

        <?php echo $form->renderEnd()?>

      </section>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var form = $('#<?php echo $form->getActiveFormWidget()->id?>');
    var deliverySelf = <?php echo OrderDeliveryType::SELF_DELIVERY?>;
    var deliveryRegion = <?php echo OrderDeliveryType::DELIVERY_REGION?>;
    var delivery = <?php echo CJavaScript::encode(array(
        OrderDeliveryType::DELIVERY_MOSCOW,
        OrderDeliveryType::DELIVERY_MOSCOW_REGION,
        OrderDeliveryType::DELIVERY_REGION
      ))?>;

    var deliveryData = <?php echo OrderDeliveryType::getJsonDeliveryData();?>;
    var currencySuffix = ' руб.';

    var paymentEPay = <?php echo OrderPaymentType::E_PAY?>;
    var paymentCash = <?php echo OrderPaymentType::CASH?>;
    var platronElements = $('#js-platron-block input:radio');
    var paymentMethodBlock = $('#OrderPayment_payment_type_id').closest('.form-row');
    var radioBlockContainer = 'div';

    paymentMethodBlock.find('input:radio[value=' + paymentEPay + ']').closest(radioBlockContainer).hide();

    form.relatedFields({rules : [
      {'action' : 'show', 'dest' : 'OrderDelivery[address]', 'src': 'OrderDelivery[delivery_type_id]', 'srcValues' : delivery},
      {'action' : 'call', 'src': 'OrderDelivery[delivery_type_id]', 'callback' : function(element, value) {
        // if( value == deliverySelf )
        // {
        //   $('.selfdelivery-block').stop(true, true).fadeIn();
        //   element.closest('fieldset').addClass('with-map');
        // }
        // else
        // {
        //   $('.selfdelivery-block').stop(true, true).fadeOut();
        //   element.closest('fieldset').removeClass('with-map');
        // }

        if( value == deliveryRegion )
        {
          var paymentCashElement = paymentMethodBlock.find('input:radio[value=' + paymentCash + ']');
          paymentCashElement.prop('checked', false).change();
          paymentCashElement.closest(radioBlockContainer).hide();
        }
        else
        {
          paymentMethodBlock.find('input:radio[value=' + paymentCash + ']').closest(radioBlockContainer).show();
        }

        var setTotalPrice = function(price) {
          price = Number(price);
          if( price > 0 )
            $('#js-total-price').html(number_format(price) + currencySuffix);
          else
            $('#js-total-price').html('Звоните');
        };

        if( deliveryData[value] && ( deliveryData[value].price > 0 || deliveryData[value].freeDeliveryPrice == 'free' ) )
        {
          if( deliveryData[value].freeDeliveryPrice == 'free' )
          {
            $('#js-delivery-price').html('Бесплатно');
            setTotalPrice($('#js-total-price').data('price'));
          }
          else
          {
            $('#js-delivery-price').html(number_format(deliveryData[value].price) + currencySuffix);
            setTotalPrice(deliveryData[value].price + $('#js-total-price').data('price'));
          }

          $('#js-delivery-block').show();
        }
        else {
          setTotalPrice($('#js-total-price').data('price'));
          $('#js-delivery-block').hide();
        }

        if( deliveryData[value] ) {
          if( $('#js-total-price').data('price') < Number(deliveryData[value].minimalPrice) )
          {
            $('#js-minimal-price').html(number_format(deliveryData[value].minimalPrice) + currencySuffix)
            $('#js-minimal-price-block').show();
            $('.js-order-submit-button').prop('disabled', true);
          }
          else
          {
            $('#js-minimal-price-block').hide();
            $('.js-order-submit-button').prop('disabled', false);
          }
        }
      }},
      {'action' : 'call', 'src' : 'OrderPayment[payment_type_id]', 'callback' : function(element, value) {
        if( value != paymentEPay )
          platronElements.prop('checked', false).change();
      }},
      {'action' : 'call', 'src' : 'OrderPayment[system_payment_type_id]', 'callback' : function(element, value) {
        if( value !== undefined ) {
          paymentMethodBlock.find('input:radio[value=' + paymentEPay + ']').click();
        }
      }}
    ]});
  });
</script>