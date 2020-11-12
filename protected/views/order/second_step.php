<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 * @var string $deliveryJsonData
 */
?>

<div class="order-page">
  <div class="order-page__wrapper wrapper">
    <h1 class="order-page__caption subcaption">
      <?php echo Yii::app()->meta->setHeader('Оформление заказа')?>
    </h1>

    <button class="mobile-back-link js-history-back only-small-mobile">Назад</button>

    <ul class="order-page__steps">
      <li class="step step--active"><a href="<?php echo $this->createUrl('order/firstStep')?>"></a></li>
      <li class="step step--active"></li>
      <li class="step"></li>
    </ul>

    <div class="order-page__content order-page__form-container">

      <?php echo $form->renderBegin()?>

        <fieldset class="form__fieldset">
          <legend class="form__fieldset-caption">Контактная информация</legend>
          <?php foreach(array('name', 'phone', 'email') as $element) {?>
            <?php echo $form->renderElement($element);?>
          <?php }?>
        </fieldset>

        <fieldset class="form__fieldset">
          <legend class="form__fieldset-caption">Способ доставки</legend>
          <div class="form__fieldset-hint">
            <p>
              Способ доставки зависит от&nbsp;выбранного региона и&nbsp;от&nbsp;суммы заказа.
              Некоторые способы доставки могут быть недоступны. Вся информация об&nbsp;условиях <a target="_blank" href="<?php echo $this->createUrl('info/index', ['url' => 'delivery']);?>">здесь</a>.
            </p>
          </div>
          <?php foreach(array('delivery_type_id'/*, 'address'*/) as $element) {?>
            <?php echo $form->getDeliveryForm()->renderElement($element);?>
          <?php }?>
          <div class="form__fieldset-part">
            <div class="form__fieldset-caption">Пункты самовывоза</div>
            <div class="form-row">
              <div class="form-field form-field--radio">
                <div class="radio-input">
                  <label class="radio js-radio">
                    <input id="OrderPayment_pickpoint_id_0" value="1" type="radio" name="OrderPickpoint[pickpoint_id]">Москва, Дорогобужская 14, корпус 1, подъезд 33
                  </label>
                </div>
                <div class="radio-input">
                  <label class="radio js-radio">
                    <input id="OrderPayment_pickpoint_id_1" value="2" type="radio" name="OrderPickpoint[pickpoint_id]">Одинцово, Маковского 20
                  </label>
                </div>
              </div>
            </div>
          </div>

          <?php echo $form->getDeliveryForm()->renderElement('address');?>

          <div class="form__fieldset-part">
            <div class="form-row">
              <div class="form-label">
                <label for="order-address">Адрес доставки*</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-address" name="order-address">
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset class="form__fieldset">
          <legend class="form__fieldset-caption">Способ оплаты</legend>
          <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
          <div id="js-platron-block" style="display: none">
            <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
          </div>
          <div class="form__fieldset-part">
            <div class="form__fieldset-subcaption">Реквизиты для выставления счета<span class="required">*</span></div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-name">Название</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-name" name="order-company-name">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-inn">ИНН</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-inn">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-kpp">КПП</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-kpp">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-legal-address">Юридический адрес</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-legal-address">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-address">Фактический адрес</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-address">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-bank">Банк - наименование</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-bank">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-bik">БИК</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-bik">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-checking-account">Расчётный счёт</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-checking-account">
              </div>
            </div>
            <div class="form-row">
              <div class="form-label">
                <label for="order-company-correspondent-account">Корреспондентский счёт</label>
              </div>
              <div class="form-field">
                <input class="inp" type="text" id="order-company-correspondent-account">
              </div>
            </div>
            <div class="form-row form-row--nolabel">
              <div class="form-field">
                <label class="checkbox js-checkbox"><input type="checkbox">с НДС</label>
              </div>
            </div>
          </div>
        </fieldset>

        <fieldset class="form__fieldset">
          <legend class="form__fieldset-caption">Комментарий</legend>
          <?php echo $form->renderElement('comment');?>
        </fieldset>

        <div class="form-submit">
          <?php echo $form->renderButtons()?>
        </div>

      <?php echo $form->renderEnd()?>

      <div class="order-page__summary js-order-fixed-panel">
        <div class="order-page__summary-caption">Ваш заказ:</div>
        <table class="order-page__summary-table">
          <tr>
            <th>Количество товара</th>
            <td>4</td>
          </tr>
          <tr>
            <th>Стоимость товаров</th>
            <td>56 000 руб.</td>
          </tr>
          <tr>
            <th>Доставка</th>
            <td>1 000 руб.</td>
          </tr>
          <tr class="order-page__summary-separator">
            <td colspan="2"></td>
          </tr>
          <tr>
            <th>Ваша скидка</th>
            <td>3 998 руб.</td>
          </tr>
          <tr>
            <th>Количество подарков</th>
            <td>4</td>
          </tr>
          <tr class="order-page__summary-total">
            <th>Итого:</th>
            <td><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
          </tr>
        </table>
        <button class="order-page__summary-submit"onclick="$('.js-form-submit-button').click()">Отправить заказ</button>
        <div class="order-page__summary-disclaimer">
          <label class="checkbox js-checkbox"><input type="checkbox">Нажимая кнопку Оформить заказ, я даю согласие на обработку своих персональных данных. Подробнее о <a href="">защите персональной информации</a>.</label>
        </div>
      </div>

    </div>
  </div>
</div>

<?php $this->renderPartial('_form_script', $_data_);?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>
