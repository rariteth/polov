<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 */
?>
<div class="basket-second-step">
  <div class="wrapper">
    <div class="basket-left-col">

      <?php echo $form->renderBegin()?>

        <fieldset class="level-1-paddings">
          <legend class="h1 uppercase">Информация о покупателе</legend>

          <?php foreach(array('name', 'phone', 'email') as $element) {?>
            <?php echo $form->renderElement($element);?>
          <?php }?>

          <div class="form-hint">
            <span class="required">*</span> - поля обязательны для заполнения
          </div>
        </fieldset>

        <fieldset class="level-1-paddings">
          <legend class="h1 uppercase">Варианты и стоимость доставки</legend>

          <?php foreach(array('delivery_type_id', 'address') as $element) {?>
            <?php echo $form->getDeliveryForm()->renderElement($element);?>
          <?php }?>

          <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
          <div id="js-platron-block">
            <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
          </div>

          <div class="form-row">
            <div class="form-field basket-radio-field">


              <div class="radio-block">
                <div class="inner">
                  <div class="item--name">Доставка велосипедов по Москве и МО</div>
                  <div class="item--text">
                    1 день <span class="item--price">от 0 руб.</span>
                  </div>
                  <div class="item--more-link">
                    <a href="#delivery-popup-1" class="js-overlay">Подробнее</a>
                  </div>
                  <div class="popup mobile-full-size-popup js-popup" id="delivery-popup-1">
                    <span class="popup--close js-popup-close"></span>
                    <div class="s18 bb uppercase m15 popup--caption">Доставка велосипедов по Москве и МО</div>
                    <div class="text-container normal-m s14">
                      <p>
                        Доставка осуществляется «до двери»: ваш заказ будет доставлен до двери
                        вашей квартиры или офиса.<br />
                        Доставка заказа, включающего велосипед, по Москве − бесплатно в пределах
                        МКАД.<br />
                        Доставка заказа, не включающего велосипед, на сумму от 10 000 руб. −
                        бесплатно в пределах МКАД.<br />
                        Доставка заказа, не включающего велосипед, на сумму до 10 000 руб. −
                        400 руб. в пределах МКАД.<br />
                        Доставка за МКАД − 20 руб/км.
                        Сборка и настройка велосипеда − бесплатно!
                      </p>
                      <p>
                        Если в день доставки связи с клиентом нет, она автоматически переносится
                        на другой день.<br />
                        Продавец оставляет за собой право самостоятельного выбора времени
                        доставки заказа, о чем клиент будет проинформирован водителем с 9 до 12
                        часов в день предполагаемой доставки.
                      </p>
                      <p>
                        В целях безопасности мы осуществляем доставку заказа только на конкретный
                        адрес и НЕ передаём товар на автостоянках, станциях метро и в других
                        общественных местах.
                      </p>
                      <p>
                        Водитель предварительно позвонит и уточнит, готовы ли вы получить заказ.
                      </p>
                      <p>
                        Доставка по Москве и МО осуществляется «до двери» вне зависимости от
                        того, на каком этаже вы живёте и есть ли в доме лифт.
                      </p>
                      <p>
                        Вместе с заказанным товаром вы получите полный комплект документов на
                        велосипед: фирменный гарантийный талон, инструкцию по эксплуатации,
                        товарный и кассовый чек.
                      </p>
                      <p>
                        В случае отказа от товара или его возврата по инициативе покупателя,
                        покупатель обязан компенсировать доставку.
                      </p>
                    </div>
                    <div class="text-center">
                      <a href="#order-delivery-1" class="btn gray-contour-btn w150btn h36btn s20 light js-popup-trigger-input">
                        Выбрать
                      </a>
                    </div>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-delivery" id="order-delivery-1" />
                  </label>
                </div>
              </div>

              <div class="radio-block">
                <div class="inner">
                  <div class="item--name">Доставка велосипедов по России</div>
                  <div class="item--text">
                    Цена по тарифам<br />
                    транспортных компаний
                  </div>
                  <div class="item--more-link">
                    <a href="#delivery-popup-2" class="js-overlay">Подробнее</a>
                  </div>
                  <div class="popup mobile-full-size-popup js-popup" id="delivery-popup-2">
                    <span class="popup--close js-popup-close"></span>
                    <div class="s18 bb uppercase m15 popup--caption">Доставка велосипедов по России</div>
                    <div class="text-container normal-m s14">
                      <p>
                        Стоимость доставки по России платная, по тарифам транспортных компаний.
                      </p>
                      <p>
                        Стоимость доставки до вашего населенного пункта уточняйте у менеджеров
                        по телефону<br />
                          <span class="bb">8 (800) 100-05-03 (с 9 до 22 по московскому времени).
                          Звонок бесплатный.</span>
                      </p>
                      <p>
                        Sportiv сотрудничает с такими крупными перевозчиками как ПЭК, Деловые
                        линии, ФАСТранс и другие.
                      </p>
                      <p>
                        Наши консультанты подберут для вас оптимальный по цене и срокам способ
                        доставки.
                      </p>
                      <p>
                        В регионы велосипеды доставляются частично разобранными с заводскими
                        настройками. Как собрать велосипед из коробки смотрите
                        <a href="" class="bb">здесь</a>
                      </p>
                    </div>
                    <div class="form two-columns-form basket-form normal-m">
                      <div class="form-row">
                        <label class="form-label required" for="order-address">
                          Точный адрес доставки<span class="required">*</span>
                        </label>
                        <div class="form-field">
                          <input type="text" class="inp" id="order-address" />
                        </div>
                      </div>
                    </div>
                    <div class="text-center">
                      <a href="#order-delivery-2" class="btn gray-contour-btn w150btn h36btn s20 light js-popup-trigger-input">
                        Выбрать
                      </a>
                    </div>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-delivery" id="order-delivery-2" />
                  </label>
                </div>
              </div>

              <div class="radio-block">
                <div class="inner">
                  <div class="item--name">Самовывоз из магазина в Москве</div>
                  <div class="item--text">
                    до 3 дней <span class="item--price">Бесплатно</span>
                  </div>
                  <div class="item--more-link">
                    <a href="#delivery-popup-3" class="js-overlay">Подробнее</a>
                  </div>
                  <div class="popup mobile-full-size-popup js-popup" id="delivery-popup-3">
                    <span class="popup--close js-popup-close"></span>
                    <div class="s18 bb uppercase m15 popup--caption">Самовывоз из магазина в Москве</div>
                    <div class="text-container normal-m s14">
                      <p>
                        Теперь вы сами можете забрать свой заказ из
                        <a href="" class="bb">веломагазина Sportiv в Москве</a>.
                      </p>
                      <p>
                        При заказе велосипеда или других велотоваров через сайт или через
                        колл-центр, вы можете выбрать опцию самовывоза из магазина.
                      </p>
                      <p>
                        Мы обязуемся в течение 3 дней (обычно быстрее) доставить ваш заказ в
                        наш магазин в Москве.
                      </p>
                      <p>
                        Заказ будет ждать вас в магазине в течение 1 дня, затем резерв
                        снимается, и товар может быть продан кому-то другому.
                      </p>
                    </div>
                    <div class="text-center">
                      <a href="#order-delivery-3" class="btn gray-contour-btn w150btn h36btn s20 light js-popup-trigger-input">
                        Выбрать
                      </a>
                    </div>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-delivery" id="order-delivery-3" />
                  </label>
                </div>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset class="level-1-paddings">
          <legend class="h1 uppercase">Оплата заказа</legend>

          <div class="form-row">
            <div class="form-field basket-radio-field">
              <div class="radio-block payment">
                <div class="inner">
                  <div class="item--icon">
                    <img src="/i/pay-icon-1.png" alt="" />
                  </div>
                  <div class="item--name">Оплата наличными при доставке по Москве и в магазине</div>
                  <div class="item--text">
                    <p>
                      Оплата заказа наличными происходит при доставке по Москве или при покупке в
                      наших магазинах велосипедов в Москве.
                    </p>
                    <p>
                      В любой момент до факта оплаты вы можете отказаться от заказа без
                      объяснения причин. При отказе вам придется оплатить доставку.
                    </p>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-payment" id="order-payment-1" />
                  </label>
                </div>
              </div>

              <div class="radio-block payment">
                <div class="inner">
                  <div class="item--icon"></div>
                  <div class="item--name">Оплата банковской картой при доставке по Москве</div>
                  <div class="item--text">
                    <p>
                      Платеж будет совершен при помощи мобильного банковского терминала. Без
                      комиссии, оплата в российских рублях.
                    </p>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-payment" id="order-payment-2" />
                  </label>
                </div>
              </div>

              <div class="radio-block payment">
                <div class="inner">
                  <div class="item--icon"></div>
                  <div class="item--name">Оплата банковской картой в магазине</div>
                  <div class="item--text">
                    <p>
                      Оплата без комиссии, принимаются карты систем Visa, MasterCard и Maestro.
                      Оплата в российских рублях через защищенное безопасное соединение. Кассир
                      магазина вправе потребовать документ, удостоверяющий личность покупателя
                      при оплате банковской картой.
                    </p>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-payment" id="order-payment-3" />
                  </label>
                </div>
              </div>

              <div class="radio-block payment">
                <div class="inner">
                  <div class="item--icon">
                    <img src="/i/pay-icon-2.png" alt="" />
                  </div>
                  <div class="item--name">Оплата по банковским реквизитам</div>
                  <div class="item--text">
                    <p>
                      При оформлении заказа следует выбрать тип оплаты «Безналичный расчет» и
                      получить от менеджера реквизиты либо счет на оплату.
                    </p>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-payment" id="order-payment-4" />
                  </label>
                </div>
              </div>

              <div class="radio-block payment">
                <div class="inner">
                  <div class="item--icon">
                    <img src="/i/pay-icon-3.png" alt="" />
                    <img src="/i/pay-icon-4.png" alt="" />
                    <img src="/i/pay-icon-5.png" alt="" />
                  </div>
                  <div class="item--name">
                    Оплата пластиковыми картами <span class="s10 nn">(VISA, Mastercard)</span><br />
                    и электронными деньгами <span class="s10 nn">(через систему Assist)</span>
                  </div>
                  <div class="item--text">
                    <p>
                      При оформлении заказа выбираете соответствующий пункт в типах оплаты.
                      После завершения оформления вас переадресует на страницу оплаты.
                      Оплата картами возможна при заказе доставки курьером в Москве и в
                      офлайн-магазине Sportiv на Ленинском проспекте.
                    </p>
                  </div>
                  <label class="btn gray-contour-btn w150btn h36btn s20 light">
                    <span>Выбрать</span>
                    <span>Выбрано</span>
                    <input type="radio" name="order-payment" id="order-payment-5" />
                  </label>
                </div>
              </div>

              <div class="radio-block payment">
                <div class="inner">
                  <div class="item--icon"></div>
                  <div class="item--name">Покупка в кредит</div>
                  <div class="item--text">
                    <p>
                      Вы можете купить велосипед в кредит. Для этого нужно выбрать пункт оплаты
                      Купить в кредит при оформлении заказа, ознакомиться с условиями и заполнить
                      анкету.
                    </p>
                  </div>
                  <a href="" class="btn gray-contour-btn h36btn s20 light simple-link">
                    Подробнее об услуге
                  </a>
                </div>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset class="level-1-paddings">
          <legend class="h1 uppercase">Комментарии к заказу</legend>

          <?php echo $form->renderElement('comment');?>
        </fieldset>

      <?php echo $form->renderButtons()?>

      <?php $form->renderEnd()?>
    </div>
  </div>
</div>
<?php //**************************?>

<?php /*
<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="white-body pre-footer">
  <div class="wrapper">
    <div class="nofloat m5">
      <h1 class="uppercase s33 fl"><?php echo Yii::app()->meta->setHeader('Корзина');?></h1>
      <div class="basket-steps">
        <a href="<?php echo $this->createUrl('order/firstStep')?>" class="step">Шаг 1: Выбор товаров</a>
        <span class="step active">Шаг 2: Выбор метода доставки и оплаты</span>
      </div>
    </div>

    <?php echo $form->renderBegin()?>

      <fieldset>
        <div class="h2">Личные данные</div>
        <?php foreach(array('name', 'phone', 'email') as $element) {?>
           <?php echo $form->renderElement($element);?>
        <?php }?>
      </fieldset>

      <fieldset>
        <div class="h2">Доставка и оплата</div>
        <?php foreach(array('delivery_type_id', 'address') as $element) {?>
          <?php echo $form->getDeliveryForm()->renderElement($element);?>
        <?php }?>

        <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
        <div id="js-platron-block">
          <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
        </div>
      </fieldset>

      <fieldset>

      </fieldset>

      <div class="form-submit">
        <div class="nofloat">
          <?php echo $form->renderButtons()?>
        </div>
      </div>

    <div class="order-form-total m10">
      <div class="s13 grey" id="js-minimal-price-block" style="display: none" >
        <span class="s18 bb uppercase black label">Минимальная сумма заказа:</span>
        <span class="s30 bb black" id="js-minimal-price"></span>
      </div>
      <div class="s13 grey" id="js-delivery-block" style="display: none">
        <span class="s18 bb uppercase black label">Стоимость доставки:</span>
        <span class="s30 bb black" id="js-delivery-price"></span>
      </div>
      <div class="s13 grey">
        <span class="s18 bb uppercase black label">Стоимость вашей покупки:</span>
        <span class="s30 bb black" id="js-total-price" data-price="<?php echo floatval($this->basket->getSumTotal());?>"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' <span class="s16 grey">руб.</span>')?></span>
      </div>
    </div>


    <div class="selfdelivery-block" style="display: none"><!--Карта проезда--></div>

    <?php echo $form->renderEnd()?>

    <div class="nofloat">
      <div class="basket-steps m40">
        <a href="<?php echo $this->createUrl('order/firstStep')?>" class="step">Шаг 1: Выбор товаров</a>
        <span class="step active">Шаг 2: Выбор метода доставки и оплаты</span>
      </div>
    </div>
  </div>
</div>
*/?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      var form = $('#<?php echo $form->getActiveFormWidget()->id?>');
      var deliverySelf = <?php echo OrderDeliveryType::SELF_DELIVERY?>;
      var deliveryRegion = <?php echo OrderDeliveryType::DELIVERY_REGION?>;
      var delivery = <?php echo CJavaScript::encode(array(
          OrderDeliveryType::DELIVERY_MOSCOW,
          OrderDeliveryType::DELIVERY_MOSCOW_REGION,
          OrderDeliveryType::DELIVERY_REGION
        ))?>;

      var deliveryData = <?php echo OrderDeliveryType::getJsonDeliveryData();?>;
      var currencySuffix = ' <span class="s16 grey">руб.</span>';

      var paymentEPay = <?php echo OrderPaymentType::E_PAY?>;
      var paymentCash = <?php echo OrderPaymentType::CASH?>;
      var platronElements = $('#js-platron-block input:radio');
      var paymentMethodBlock = $('#OrderPayment_payment_type_id').closest('.form-row');
      var radioBlockContainer = 'div';

      paymentMethodBlock.find('input:radio[value=' + paymentEPay + ']').closest(radioBlockContainer).hide();

      form.relatedFields({rules : [
        {'action' : 'show', 'dest' : 'OrderDelivery[address]', 'src': 'OrderDelivery[delivery_type_id]', 'srcValues' : delivery},
        {'action' : 'call', 'src': 'OrderDelivery[delivery_type_id]', 'callback' : function(element, value) {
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
  });
</script>