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

            <?php GitinvestHelper::renderDeliveryInfo($this->getBasket()->getCollection())?>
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

        <?php /*
        <div class="order-page--aside-price">
          <div class="order-page--aside-price-label">Стоимость доставки:</div>
          <div class="order-page--aside-price-value">
            650 руб
          </div>
        </div>
        */?>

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

    var city = '<?php echo Yii::app()->location->getCurrentLocation()->getCity()?>, ';
    var formSelector = '#<?php echo $form->getActiveFormWidget()->id?>';
    var form = $(formSelector);
    var currencySuffix = ' <span class="s16 grey">руб.</span>';

    var delivery = {
      self: <?php echo OrderDeliveryType::SELF_DELIVERY?>,
      region: <?php echo OrderDeliveryType::DELIVERY_REGION?>,
      moscow: <?php echo OrderDeliveryType::DELIVERY_MOSCOW?>, // сейчас и Москва и Московский регион
      //moscowRegion: <?php echo OrderDeliveryType::DELIVERY_MOSCOW_REGION?>,
      fast: <?php echo OrderDeliveryType::DELIVERY_FAST?>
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
      //creditBuyOnCredit: 4, //КупиВКредит
      //creditRussianStandard: 5, //Онлайн кредит "Русский Стандарт"
      //creditDirect: 7, //Онлайн кредит "Директ Кредит"
      eMany: 12, //Электронные деньги
      credit: 18, //Кредит
      tinkoff: 15 // Тинькофф Эквайринг
    };

    var radioBlockContainer = 'div';
    var distanceMkad = $('#OrderDelivery_distance');

    distanceMkad.forceNumericOnly();
    distanceMkad.on('keyup', function() {
      $(this).change();
    });

    var checkDelivery = function(deliveryTypeId, element) {

      function init() {
/*        window.validatePopup();
        _checkFormField();
        _calcDelivery();
        _checkMinimalPrice();*/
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
            showPaymentElements([pay.bankCard, pay.bankTransfer, pay.paymentForward, pay.eMany, pay.credit]);

            $('#OrderDelivery_address').val(city).trigger('change');

            $('.js-delivery-calc-link').show();
            break;

          case delivery.moscow.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.eMany, pay.credit, pay.tinkoff]);
            break;

          case delivery.self.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankTransfer]);
            break;

          case delivery.fast.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.eMany, pay.credit]);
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

    function getParentBlock(element)
    {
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