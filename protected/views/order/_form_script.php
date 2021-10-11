<?php
/**
 * @var OrderController $this
 * @var FOrderForm $form
 * @var array $_data_
 * @var string $deliveryJsonData
 */
?>

<script>

  document.addEventListener('DOMContentLoaded', function() {

    // Сбрасываем радио самовыза
    if( $('#OrderDelivery_pickpoint_id').val() == '' )
      $('.js-pickpoint').prop('checked', false);

    $('.js-pickpoint').on('change', function(e) {
      $('#OrderDelivery_pickpoint_id').val('');
      if($(this).prop('checked') )
        $('#OrderDelivery_pickpoint_id').val($(this).val()).change();
    });

    var deliveryData = <?php echo $deliveryJsonData;?>;
    var city = '';
    var cityAddress = '';//city + ', ';
    var formSelector = '#<?php echo $form->getActiveFormWidget()->id?>';
    var form = $(formSelector);
    var currencySuffix = ' руб.';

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
      QRCode: 14, //QRCode
      credit: 18, //Кредит
      tinkoff: 15 // Тинькофф Эквайринг
    };

    var radioBlockContainer = 'div';
    var distanceMkad = $('#OrderDelivery_distance');
    distanceMkad.typeNumberOnly();
    distanceMkad.on('keyup', function() {
      $(this).change();
    });

    var lastSelectedDelivery;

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
            $('#OrderDelivery_address').attr('placeholder', 'Город доставки').val(cityAddress).trigger('change');
            $('#OrderDelivery_address_em_').text('Необходимо заполнить поле «Город доставки».');
            $('.js-delivery-city-block').show();
            showPaymentElements([pay.bankCard, pay.bankTransfer, pay.QRCode]);
            lastSelectedDelivery = delivery.region;
            break;

          case delivery.moscowRegion.toString():
            //showPaymentElements([pay.bankCard, pay.bankTransfer, pay.paymentForward, pay.eMany, pay.credit]);
            // $('#OrderDelivery_address').val(cityAddress).trigger('change');
            if (lastSelectedDelivery != delivery.moscowRegion) {
              $('#OrderDelivery_address').val('Московская область, ').attr('placeholder', 'Адрес доставки').trigger('change');
            }
            $('#OrderDelivery_address_em_').text('Необходимо заполнить поле «Адрес доставки».');
            //$('.js-delivery-calc-link').show();
            $('.js-delivery-city-block').show();
            showPaymentElements([pay.cash, pay.bankCard, pay.bankTransfer, pay.QRCode]);
            lastSelectedDelivery = delivery.moscowRegion;
            break;

          case delivery.moscow.toString():
            $('.js-city').text('Москва');
            $('#OrderDelivery_address').val('Москва, ').attr('placeholder', 'Адрес доставки').trigger('change');
            $('#OrderDelivery_address_em_').text('Необходимо заполнить поле «Адрес доставки».');
            $('.js-delivery-city-block').hide();
            showPaymentElements([pay.cash, pay.bankCard, pay.bankTransfer, pay.QRCode]);
            lastSelectedDelivery = delivery.moscow;
            break;

          case delivery.self.toString():
            showPaymentElements([pay.cash, pay.bankCard, pay.bankTransfer, pay.QRCode]);
            lastSelectedDelivery = delivery.self;
            break;

          case delivery.fast.toString():
            //showPaymentElements([pay.cash, pay.bankCard, pay.bankCardOnReceipt, pay.bankTransfer, pay.eMany, pay.credit, pay.QRCode]);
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
      return element.closest(radioBlockContainer);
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
          'dest': 'pickpoint_id',
          'src': 'OrderDelivery[delivery_type_id]',
          'srcValues': delivery.self
        },
        {
          'action': 'show',
          'dest': 'BillDetails[name]',
          'src': 'OrderPayment[payment_type_id]',
          'srcValues': pay.bankTransfer
        },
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
          'srcValues': delivery.moscowRegion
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
        },
        {
          'action': 'call',
          'src': 'OrderDelivery[delivery_type_id]',
          'callback': function(element, value) {
            if($('#js-action-delivery-message').length)
            {
              if(value == delivery.region)
                $('#js-action-delivery-message').show();
              else
                $('#js-action-delivery-message').hide();
            }
          }
        },
      ]
    });

    $(document).on('afterReplaceWith', function() {
      if( $(formSelector).length > 0 )
        $(formSelector)['relatedFields']('refresh');
    });
  });

</script>
