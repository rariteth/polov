<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 */
?>

<div class="no-overflow">
  <div class="wrapper wide">
    <?php $this->renderOverride('_breadcrumbs');?>

    <div class="basket--group js-ecommerce-checkout" data-ecommerce="<?php echo $this->eeCommerce->json('checkout', [$this->basket->collection, 2]) ?>">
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
              <span>Шаг 2: Оформление заявки</span>
            </li>
            <li>
              <span>Заявка оформлена</span>
            </li>
          </ul>
        </div>

        <?php echo $form->renderBegin()?>

          <fieldset>
            <div class="h3">Личные данные</div>
            <?php foreach(array('name', 'phone', 'email', 'comment') as $element) {?>
               <?php echo $form->renderElement($element);?>
                <?php if( $element == 'email' ) {?><div class="form-row" style="margin-top: 5px;"><div class="form-field">Даем скидку 3% на первый заказ, если оставите свой e-mail</div></div><?php }?>
            <?php }?>
          </fieldset>

        <?php /*
          <fieldset>
            <div class="h3">Способы доставки</div>
            <?php foreach(array('delivery_type_id', 'address') as $element) {?>
              <?php echo $form->getDeliveryForm()->renderElement($element);?>
            <?php }?>
          </fieldset>

          <fieldset>
            <div class="h3">Способы оплаты</div>

            <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
            <div id="js-platron-block">
              <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
            </div>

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
        */?>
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
            Стоимость вашей заявки: <span id="js-total-price" data-price="<?php echo floatval($this->basket->getSumTotal());?>"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></span>
          </div>

          <div class="form-submit">
            <?php echo $form->renderButtons()?>
          </div>

          <!--noindex-->
          <p style="font-size: 10px; margin-left: 0px; margin-top: 16px; color: #999999;">Нажимая кнопку, Вы даете согласие на обработку<br>персональных данных. Данные используются для<br>обратной связи и НЕ передаются третьим лицам.</p>
          <!--/noindex-->

        <?php echo $form->renderEnd()?>

      </section>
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