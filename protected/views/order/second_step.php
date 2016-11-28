<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 */
?>
<div class="basket-second-step">
  <div class="wrapper">
    <div class="basket-left-col">
      <div class="level-1-paddings nofloat m30">
        <legend class="h1 half-m">Промокод</legend>

        <?php $this->widget('frontend.extensions.promoCode.PromoCodeWidget')?>
      </div>

      <?php echo $form->renderBegin()?>

        <fieldset class="level-1-paddings" id="phone-number">
          <legend class="h1 extended-m">Информация о покупателе</legend>

          <?php foreach(array('name', 'phone', 'email') as $element) {?>
            <?php echo $form->renderElement($element);?>
          <?php }?>

          <div class="form-hint">
            <span class="required">*</span> - поля обязательны для заполнения
          </div>
        </fieldset>

        <fieldset class="level-1-paddings" id="delivery">
          <legend class="h1">Выберите вариант доставки</legend>
          <?php echo $form->getDeliveryForm()->renderElement('delivery_type_id');?>

          <?php //echo $form->getDeliveryForm()->renderElement('delivery_type_item_id');?>

          <div class="address-field">
            <?php echo $form->getDeliveryForm()->renderElement('address');?>
            <?php echo $form->getDeliveryForm()->renderElement('distance_to_mkad');?>
            <a href="#delivery-calc-popup"<?php if(Yii::app()->location->isMoscow() || Yii::app()->location->isMoscowRegion() ) echo ' style="display: none"' ?>
               data-ajax-type="GET"
               data-ajax-url=" <?php echo Yii::app()->createUrl('delivery/basket') ?>"
               data-ajax-params=""
               class="address-field--delivery-helper s12 green js-ajax-overlay js-delivery-calc-link">
              Узнать стоимость доставки
            </a>
          </div>
        </fieldset>

        <fieldset class="level-1-paddings" id="payment">
          <legend class="h1">Выберите вариант оплаты</legend>
          <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
        </fieldset>

        <fieldset class="level-1-paddings" id="terms">
          <legend class="h1">Пользовательское соглашение*</legend>
          <div class="form-row">
            <div class="form-field">
              <?php echo $form->renderElement('agreementConfirmed');?>
            </div>
          </div>

          <div class="popup mobile-full-size-popup agreement-popup js-popup" id="agreement">
            <span class="popup--close js-popup-close"></span><div class="s18 bb uppercase m15 popup--caption">Пользовательское соглашение</div>
            <div class="text-container normal-m s14"><?php echo ViewHelper::getUserAgreement();?></div>
            <span class="btn green-btn h33btn p12btn uppercase s19 medium js-popup-close">Закрыть</span>
          </div>
          <script>
            document.addEventListener('DOMContentLoaded', function() {
              $('.agreement-popup .text-container').perfectScrollbar();
            });
          </script>
        </fieldset>

        <fieldset class="level-1-paddings">
          <legend class="h1">Комментарии к заказу</legend>
          <?php echo $form->renderElement('comment');?>

          <div class="button-block" id="button-block">
            <div class="m20"></div>
            <?php echo $form->renderButtons()?>
          </div>
        </fieldset>

      <?php $form->renderEnd()?>
    </div>
  </div>
</div>

<script>

  document.addEventListener('DOMContentLoaded', function() {
      var city = '<?php echo Yii::app()->location->getName()?>, ';
      var form = $('#<?php echo $form->getActiveFormWidget()->id?>');
      var deliverySelf = <?php echo OrderDeliveryType::SELF_DELIVERY?>;
      var deliveryRegion = <?php echo OrderDeliveryType::DELIVERY_REGION?>;
      var deliveryMoscowRegion = <?php echo OrderDeliveryType::DELIVERY_MOSCOW?>;
      var delivery = <?php echo CJavaScript::encode(OrderDeliveryType::getAddressAvailableList())?>;
      var currencySuffix = ' <span class="s16 grey">руб.</span>';

      var paymentEPay = <?php echo OrderPaymentType::E_PAY?>;
      var paymentCash = <?php echo OrderPaymentType::CASH?>;
      var platronElements = $('#js-platron-block input:radio');
      var paymentMethodBlock = $('#OrderPayment_payment_type_id').closest('.form-row');
      var radioBlockContainer = 'div';

      //paymentMethodBlock.find('input:radio[value=' + paymentEPay + ']').closest(radioBlockContainer).hide();

      form.relatedFields({rules : [
        {'action' : 'show', 'dest' : 'OrderDelivery[address]', 'src': 'OrderDelivery[delivery_type_id]', 'srcValues' : delivery},
        {'action' : 'show', 'dest' : 'OrderDelivery[distance_to_mkad]', 'src': 'OrderDelivery[delivery_type_id]', 'srcValues' : deliveryMoscowRegion},
        {'action' : 'call', 'src': 'OrderDelivery[delivery_type_id]', 'callback' : function(element, value) {
          validatePopup();

          if( value == deliverySelf )
          {
            $('.selfdelivery-block').stop(true, true).fadeIn();
            element.closest('fieldset').addClass('with-map');
          }
          else
          {
            $('.selfdelivery-block').stop(true, true).fadeOut();
            element.closest('fieldset').removeClass('with-map');
          }

          if( value == deliveryRegion )
          {
            $('#OrderDelivery_address').val(city).trigger('change');

            var paymentCashElement = paymentMethodBlock.find('input:radio[value=' + paymentCash + ']');
            paymentCashElement.prop('checked', false).change();
            paymentCashElement.closest(radioBlockContainer).hide();
            $('#block-cash-pay').hide();
            $('#input-cash-pay').prop('checked', false);
            $('#input-cash-pay').closest('label').removeClass('checked');

            $('.js-delivery-calc-link').show();
          }
          else
          {
            if( $('#OrderDelivery_address').val() == city )
              $('#OrderDelivery_address').val('').trigger('change');

            paymentMethodBlock.find('input:radio[value=' + paymentCash + ']').closest(radioBlockContainer).show();
            $('#block-cash-pay').show();

            $('.js-delivery-calc-link').hide();
          }

          var setTotalPrice = function(price) {
            price = Number(price);
            if( price > 0 )
              $('.js-total-price').html(number_format(price) + currencySuffix);
            else
              $('.js-total-price').html('Звоните');
          };

          if( deliveryData[value] && ( deliveryData[value].price > 0 || deliveryData[value].freeDelivery ) )
          {
            if( deliveryData[value].freeDelivery )
            {
              $('.js-delivery-price').html('Бесплатно');
              setTotalPrice($('.js-total-price').data('price'));
            }
            else
            {
              $('.js-delivery-price').html(number_format(deliveryData[value].price) + currencySuffix);
              setTotalPrice(deliveryData[value].price + $('.js-total-price').data('price'));
            }

            $('.js-delivery-block').show();
          }
          else {
            setTotalPrice($('.js-total-price').data('price'));
            $('.js-delivery-block').hide();
          }

          if( deliveryData[value] ) {
            if( $('.js-total-price').data('price') < Number(deliveryData[value].minimalPrice) )
            {
              $('.js-minimal-price').html(number_format(deliveryData[value].minimalPrice) + currencySuffix);
              $('.js-minimal-price-block').show();
              $('.js-order-submit-button').prop('disabled', true);
            }
            else
            {
              $('.js-minimal-price-block').hide();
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

    $(document).on('afterReplaceWith', function() {
      form['relatedFields']('refresh');
    });
  });

</script>