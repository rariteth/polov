<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 * @var \argilla\ext\onTime\DeliveryInformation $deliveryInformation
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

              <div class="form-row order-page--delivery-info js-delivery-block" style="display: none;">
                <div class="js-delivery-city-block">
                  Город доставки: <a class="product-card--delivery-city js-change-delivery-city" style="cursor: pointer">г. <span class="js-city"><?php echo Yii::app()->location->getCurrentLocation()->getCity();?></span></a>
                </div>
                <div class="js-delivery-info">
                  <?php echo GitinvestHelper::renderDeliveryInfo($deliveryInformation)?>
                </div>
              </div>

              <?php /*
              <div class="fieldset--caption">Выберите способ оплаты</div>
              <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
              <div id="js-platron-block">
                <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
              </div>
              */ ?>

              <div class="form-row">
                <div class="form-field">
                  <textarea class="inp" placeholder="Адрес доставки" rows="3"></textarea>
                </div>
              </div>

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
            При отправке заказа<br>
            мы сможем вам предложить<br>
            дополнительные скидки
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>

  document.addEventListener('DOMContentLoaded', function() {

    var deliveryData = <?php echo $deliveryJsonData;?>;
    var city = '<?php echo Yii::app()->location->getCurrentLocation()->getCity()?>';
    var cityAddress = city + ', ';
    var formSelector = '#<?php echo $form->getActiveFormWidget()->id?>';
    var form = $(formSelector);
    var currencySuffix = ' <span class="currency"><span>₽</span></span>';

    var delivery = {
      self: <?php echo OrderDeliveryType::SELF_DELIVERY?>,
      region: <?php echo OrderDeliveryType::DELIVERY_REGION?>,
      moscow: <?php echo OrderDeliveryType::DELIVERY_MOSCOW?>, // сейчас и Москва и Московский регион
      moscowRegion: <?php echo OrderDeliveryType::DELIVERY_MOSCOW_REGION?>,
      fast: <?php echo OrderDeliveryType::DELIVERY_FAST?>
    };

    // Список только доставок, без самовывоза
    var deliveryList = [
      delivery.moscow,
      delivery.moscowRegion,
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
    distanceMkad.typeNumberOnly();
    distanceMkad.on('keyup', function() {
      $(this).change();
    });

    var checkDelivery = function(deliveryTypeId, element) {

      function init() {
        _checkFormField();
        _calcDelivery();
        //_checkMinimalPrice();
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

        $('.js-city').text(city);

        switch(deliveryTypeId)
        {
          // Доставка в регионы
          case delivery.region.toString():
            $('#OrderDelivery_address').val(cityAddress).trigger('change');
            $('.js-delivery-city-block').show();
            break;

          case delivery.moscowRegion.toString():
            //showPaymentElements([pay.bankCard, pay.bankTransfer, pay.paymentForward, pay.eMany, pay.credit]);
            // $('#OrderDelivery_address').val(cityAddress).trigger('change');
            $('#OrderDelivery_address').val('Московская область, ').trigger('change');
            //$('.js-delivery-calc-link').show();
            $('.js-delivery-city-block').show();
            break;

          case delivery.moscow.toString():
            $('.js-city').text('Москва');
            $('#OrderDelivery_address').val('Москва, ').trigger('change');
            $('.js-delivery-city-block').hide();
            //showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.eMany, pay.credit, pay.tinkoff]);
            break;

          case delivery.self.toString():
            //showPaymentElements([pay.cash, pay.bankCard, pay.bankTransfer]);
            break;

          case delivery.fast.toString():
            //showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.eMany, pay.credit]);
            break;

          default:
            if($('#OrderDelivery_address').val() == cityAddress)
              $('#OrderDelivery_address').val('').trigger('change');

            //$('.js-delivery-calc-link').hide();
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
          $('.js-delivery-info').html(deliveryType.deliveryInfo);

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

    function showPaymentElements(idList)
    {
      var allElements = argilla.dom.getElementByName('OrderPayment[payment_type_id]');
      var showElementsList = [];
      var hideElementsList = [];
      allElements.each(function() {
        if( argilla.inArray($(this).val(), idList) )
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
