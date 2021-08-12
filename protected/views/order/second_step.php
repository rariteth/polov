<?php
/**
 * @var BasketController $this
 * @var FOrderForm $form
 * @var string $deliveryJsonData
 * @var \argilla\order\entity\Order $order
 * @var \argilla\modules\remainder\models\Warehouse[] $pickPointList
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
          <?php foreach(array('delivery_type_id') as $element) {?>
            <?php echo $form->getDeliveryForm()->renderElement($element);?>
          <?php }?>

          <div class="form__fieldset-part">
            <div class="form__fieldset-caption">Пункты самовывоза<span class="required">*</span></div>
            <div class="form-row">
              <div class="form-field form-field--radio">
                <?php foreach($pickPointList as $warehouse) {?>
                  <div class="radio-input">
                    <label class="radio js-radio">
                      <input class="js-pickpoint" value="<?php echo $warehouse->id;?>" type="radio" name="pickpoint_id"><?php echo $warehouse->address;?>
                    </label>
                  </div>
                <?php }?>
              </div>
            </div>
            <?php echo $form->getDeliveryForm()->renderElement('pickpoint_id');?>
          </div>

          <?php if( SiteHelper::isRegionFreedDelivery() ) {?>
            <div id="js-action-delivery-message"><?php echo $this->textBlockRegister('Акция на доставку', 'На доставку данного товара действует акция! Подробности сообщит менеджер при подтверждении заказа. Спасибо, что выбрали ПоловЪ!', null);?></div>
          <?php }?>

          <div class="form__fieldset-part">
            <?php echo $form->getDeliveryForm()->renderElement('address');?>
          </div>

          <div class="form__fieldset-part">
            <?php echo $form->getDeliveryForm()->renderElement('distance');?>
          </div>

        </fieldset>

        <fieldset class="form__fieldset">
          <legend class="form__fieldset-caption">Способ оплаты</legend>
          <?php echo $form->getPaymentForm()->renderElement('payment_type_id');?>
          <?php /*
          <div id="js-platron-block" style="display: none">
            <?php echo $form->getPaymentForm()->renderElement('system_payment_type_id');?>
          </div>
          */?>

          <div class="form__fieldset-part">
            <div class="form__fieldset-subcaption">Реквизиты для выставления счета (для юр. лиц)<span class="required">*</span></div>
            <?php echo $form->getPaymentForm()->elements['billDetails']->renderElements()?>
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
            <td><?php echo $this->basket->countAmount();?></td>
          </tr>
          <?php /*
          <tr>
            <th>Стоимость товаров</th>
            <td><?php echo PriceHelper::price($this->basket->getSum(), ' руб.');?></td>
          </tr>
          */?>
          <tr class="js-delivery-block">
            <th>Доставка</th>
            <td><span class="price js-delivery-price">...</span></td>
          </tr>
          <tr class="order-page__summary-separator">
            <td colspan="2"></td>
          </tr>
          <?php if( PriceHelper::isNotEmpty($this->basket->getEconomy()) ) { // to-do: вычесть стоимость доствки?>
            <tr>
              <th>Ваша скидка</th>
              <td><?php echo PriceHelper::price($this->basket->getEconomy(), ' руб.');?></td>
            </tr>
          <?php }?>
          <?php if( $giftsCount = $order->getCustomField('giftsCount') ) {?>
          <tr>
            <th>Количество подарков</th>
            <td><?php echo $giftsCount;?></td>
          </tr>
          <?php }?>
          <tr class="order-page__summary-total">
            <th>Итого:</th>
            <td class="js-total-price" data-price="<?php echo floatval($this->basket->getSumTotal());?>"><?php echo PriceHelper::price($this->basket->getSumTotal(), ' руб.')?></td>
          </tr>
        </table>
        <button class="order-page__summary-submit"onclick="$('.js-form-submit-button').click()">Отправить заказ</button>
        <div class="order-page__summary-disclaimer">
          <label class="checkbox  is-checked">Нажимая кнопку Отправить заказ, я даю согласие на обработку своих персональных данных. Подробнее о <a  target="_blank" href="<?php echo $this->createUrl('info/index', ['url' => 'politika_konfidencialnosti']);?>">защите персональной информации</a>.</label>
        </div>
      </div>

    </div>
  </div>
</div>

<?php $this->renderPartial('_form_script', $_data_);?>

<?php $this->renderPartial('frontend.modules.abandonedCart.views.frontend')?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>
