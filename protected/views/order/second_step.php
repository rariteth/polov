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

        <?php $this->widget('frontend.extensions.promoCode.PromoCodeWidget', [
          'submitButtonCssClass' => 'center btn green-btn h33btn p12btn uppercase s19 medium promo-code-submit-btn',
          'clearButtonCssClass' => 'center btn h33btn p12btn uppercase s19 medium promo-code-submit-btn',
        ]) ?>
      </div>

      <?php echo $form->renderBegin() ?>

      <fieldset class="level-1-paddings" id="phone-number">
        <legend class="h1 extended-m">Информация о покупателе</legend>

        <?php foreach(array('name', 'phone', 'email') as $element) { ?>
          <?php echo $form->renderElement($element); ?>
        <?php } ?>

        <div class="form-hint">
          <span class="required">*</span> - поля обязательны для заполнения
        </div>
      </fieldset>

      <fieldset class="level-1-paddings" id="delivery">
        <legend class="h1">Выберите вариант доставки</legend>
        <?php echo $form->getDeliveryForm()->renderElement('delivery_type_id'); ?>

        <?php //echo $form->getDeliveryForm()->renderElement('delivery_type_item_id');?>

        <div class="address-field">
          <?php echo $form->getDeliveryForm()->renderElement('address'); ?>
          <?php
          //Временно отключена информация о доставе в реигоны refs #38080
          /*
          <a href="#delivery-calc-popup"<?php if( Yii::app()->location->isMoscow() || Yii::app()->location->isMoscowRegion() ) echo ' style="display: none"' ?>
            data-ajax-type="GET"
            data-ajax-url=" <?php echo Yii::app()->createUrl('delivery/basket') ?>"
            data-ajax-params=""
            class="address-field--delivery-helper s12 green js-ajax-overlay js-delivery-calc-link">
            Узнать стоимость доставки
          </a>
          */?>
        </div>
        <div class="address-field">
          <?php echo $form->getDeliveryForm()->renderElement('distance'); ?>
        </div>
      </fieldset>

      <fieldset class="level-1-paddings" id="payment">
        <legend class="h1">Выберите вариант оплаты</legend>
        <?php echo $form->getPaymentForm()->renderElement('payment_type_id'); ?>
      </fieldset>

      <fieldset class="level-1-paddings" id="terms">
        <legend class="h1">Пользовательское соглашение*</legend>
        <div class="form-row">
          <div class="form-field">
            <?php echo $form->renderElement('agreementConfirmed'); ?>
          </div>
        </div>

        <div class="popup mobile-full-size-popup agreement-popup js-popup" id="agreement">
          <span class="popup--close js-popup-close"></span>
          <div class="s18 bb uppercase m15 popup--caption">Пользовательское соглашение</div>
          <div class="text-container normal-m s14"><?php echo ViewHelper::getUserAgreement(); ?></div>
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
        <?php echo $form->renderElement('comment'); ?>

        <div class="button-block" id="button-block">
          <div class="m20"></div>
          <?php echo $form->renderButtons() ?>
        </div>
      </fieldset>

      <?php echo $form->renderEnd() ?>
    </div>
  </div>
</div>

<script>

  document.addEventListener('DOMContentLoaded', function() {

    function inArray(value, array) {
      for(var i=0; i<array.length; i++) {
        if(value == array[i]) return true;
      }

      return false;
    }

    jQuery.fn.forceNumericOnly = function() {
      return this.each(function()
      {
        $(this).keydown(function(e)
        {
          var key = e.charCode || e.keyCode || 0;
          // Разрешаем backspace, tab, delete, стрелки, обычные цифры и цифры на дополнительной клавиатуре
          return (
          key == 8 ||
          key == 9 ||
          key == 46 ||
          (key >= 37 && key <= 40) ||
          (key >= 48 && key <= 57) ||
          (key >= 96 && key <= 105));
        });
      });
    };

    var city = '<?php echo Yii::app()->location->getName()?>, ';
    var formSelector = '#<?php echo $form->getActiveFormWidget()->id?>';
    var form = $(formSelector);
    var currencySuffix = ' <span class="s16 grey">руб.</span>';

    var delivery = {
      self: <?php echo OrderDeliveryType::SELF_DELIVERY?>,
      region: <?php echo OrderDeliveryType::DELIVERY_REGION?>,
      moscow: <?php echo OrderDeliveryType::DELIVERY_MOSCOW?>, // сейчас и Москва и Московский регион
      //moscowRegion: <?php echo OrderDeliveryType::DELIVERY_MOSCOW_REGION?>,
      fast: <?php echo OrderDeliveryType::DELIVERY_FAST?>,
    };

    // Список только доставок, без самовывоза
    var deliveryList = [
      delivery.moscow,
      delivery.region,
      delivery.fast
    ];

    var pay = {
      cash: 1, //Наличные
      bankTransfer: 2, //Банковский перевод
      bankCard: 3, //Банковской картой на сайте
      bankCardOnReceipt: 8, //Банковской картой при получении
      paymentForward: 9, //Наложенный платеж
      creditBuyOnCredit: 4, //КупиВКредит
      creditRussianStandard: 5, //Онлайн кредит "Русский Стандарт"
      creditDirect: 7, //Онлайн кредит "Директ Кредит"
      eMany: 12 //Электронные деньги
    };

    var radioBlockContainer = 'div';
    var distanceMkad = $('#OrderDelivery_distance');

    distanceMkad.forceNumericOnly();
    distanceMkad.on('keyup', function() {
      $(this).change();
    });

    var checkDelivery = function(deliveryTypeId, element) {

      function init() {
        window.validatePopup();
        _checkFormField();
        _calcDelivery();
        _checkMinimalPrice();
      };

      function _setTotalPrice(price)  {
       price = Number(price);
       if( price > 0 )

       $('.js-total-price').html(number_format(price) + currencySuffix);
       else
       $('.js-total-price').html('Звоните');
      };

      function _checkMinimalPrice() {
        if( !deliveryData[deliveryTypeId] )
          return;

        if($('.js-total-price').data('price') < Number(deliveryData[deliveryTypeId].minimalPrice)) {
          $('.js-minimal-price').html(number_format(deliveryData[deliveryTypeId].minimalPrice) + currencySuffix);
          $('.js-minimal-price-block').show();
          $('.js-order-submit-button').prop('disabled', true);
        }
        else {
          $('.js-minimal-price-block').hide();
          $('.js-order-submit-button').prop('disabled', false);
        }
      };

      function _checkFormField() {

        switch(deliveryTypeId)
        {
          // Доставка в регионы
          case delivery.region.toString():
            showPaymentElements([pay.bankCard, pay.bankTransfer, pay.paymentForward, pay.creditBuyOnCredit, pay.creditRussianStandard, pay.creditDirect, pay.eMany]);

            $('#OrderDelivery_address').val(city).trigger('change');

            $('.js-delivery-calc-link').show();
          break;

          case delivery.moscow.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.creditBuyOnCredit, pay.creditRussianStandard, pay.creditDirect, pay.eMany]);
          break;

          case delivery.self.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankTransfer]);
          break;

          case delivery.fast.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.creditBuyOnCredit, pay.creditRussianStandard, pay.creditDirect, pay.eMany]);
          break;

          default:
            if($('#OrderDelivery_address').val() == city)
              $('#OrderDelivery_address').val('').trigger('change');

            $('.js-delivery-calc-link').hide();
            break;
        }
      };

      function _calcDelivery() {
        if( !deliveryTypeId ) {
          $('.js-delivery-block').hide();
          return;
        }

        var totalPrice = $('.js-total-price').data('price');
        var deliveryPrice = 0;
        var deliveryType = deliveryData[deliveryTypeId];

        if(deliveryType.price > 0 || deliveryType.freeDelivery) {
          if(deliveryType.freeDelivery) {
            deliveryPrice = 0;
          }
          else {
            deliveryPrice = deliveryType.price;
            totalPrice += deliveryType.price;
          }

          $('.js-delivery-block').show();
        }
        else {
          $('.js-delivery-block').hide();
        }

        if(deliveryType.distancePrice > 0) {
          if(distanceMkad.length > 0 && distanceMkad.val()) {
            var distanceSum = Number(distanceMkad.val()) * deliveryType.distancePrice;

            totalPrice += distanceSum;
            deliveryPrice += distanceSum;
          }
        }

       if( deliveryPrice == 0 )
          $('.js-delivery-price').html('Бесплатно');
        else
          $('.js-delivery-price').html(number_format(deliveryPrice) + currencySuffix);

        _setTotalPrice(totalPrice);

      };

      init();
    };

    function getParentBlock(element) {
      return element.parent(radioBlockContainer);
    }

    function showElements(elementList)
    {
      for(var i in elementList) {
        getParentBlock(elementList[i]).show();
      }
    }

    function hideElements(elementList)
    {
      for(var i in elementList) {
        var parent = getParentBlock(elementList[i].prop('checked', false).change());
        parent.hide();
      }
    }

    function getElementByNameAndValue(name, value) {

      if( value === undefined )
        return $('[name=' + name + '][type!=hidden]');

      return $('[name=' + name + '][type!=hidden][value=' + value + ']');
    }

    function showPaymentElements(idList)
    {
      var allElements = getElementByNameAndValue('OrderPayment\\[payment_type_id\\]');
      var showElementsList = [];
      var hideElementsList = [];
      allElements.each(function() {
        if( inArray($(this).val(), idList) )
          showElementsList.push($(this));
        else
          hideElementsList.push($(this))
      });

      hideElements(hideElementsList);
      showElements(showElementsList);
    }

    function showSelfDeliveryMap(deliveryTypeId, element, selfDeliverySelector) {
      if(deliveryTypeId == delivery.self) {
        $(selfDeliverySelector).stop(true, true).fadeIn();
        element.closest('fieldset').addClass('with-map');
      } else {
        $(selfDeliverySelector).stop(true, true).fadeOut();
        element.closest('fieldset').removeClass('with-map');
      }
    };

    form.relatedFields({
      rules: [
        {
          'action': 'show',
          'dest': 'OrderDelivery[address]',
          'src': 'OrderDelivery[delivery_type_id]',
          'srcValues': deliveryList
        },
       {
          'action': 'show',
          'dest': 'OrderDelivery[distance]',
          'src': 'OrderDelivery[delivery_type_id]',
          'srcValues': delivery.moscow
        },
       {
          'action': 'call', 'src': 'OrderDelivery[delivery_type_id]', 'callback': function(element, value) {
            showSelfDeliveryMap(value, element, '.selfdelivery-block');
            checkDelivery(value, element);
          }
        },
        {
          'action': 'call',
          'src': 'OrderDelivery[distance]',
          'callback': function(element, value) {
            checkDelivery($('[name=OrderDelivery\\[delivery_type_id\\]]:checked').val(), element);
          }
        }
      ]
    });

    $(document).on('afterReplaceWith', function() {
      if( $(formSelector).length > 0 )
        $(formSelector)['relatedFields']('refresh');
    });
  });

</script>