<?php
/**
 * @var FController $this
 */
?>

<?php $fastOrder = $this->basket->ui->getFastOrderUI();?>
<?php $fastOrder->beginPopup(['class' => 'popup fast-order-popup'])?>
  <!--noindex-->
  <?php echo $fastOrder->buttonClose(['class' => 'popup__close js-close-popup']);?>
  <div class="popup__caption">Быстрый заказ</div>

  <?php $fastOrder->beginTemplate()?>
    <div class="fast-order-popup__product">
      <a href="{url}" class="fast-order-popup__product-image">
        <img src="{img}" alt="" />
      </a>
      <div class="fast-order-popup__product-content">
        <div class="fast-order-popup__product-name">
          <a href="{url}">{name}</a>
        </div>
        {articul}
        <br/>
        Выбрано: {amount} {amountSuffix}
      </div>
      <div class="fast-order-popup__product-price">
<?php /*        <div class="old-price">1 999 руб.</div> */?>
        <div class="price">{sum}</div>
      </div>
    </div>
  <?php $fastOrder->endTemplate()?>

  <div class="fast-order-popup__form">
    <div id="<?php echo $fastOrder->successMessageId?>" style="display: none">
      <?php echo $this->textBlockRegister('Успешный быстрый заказ', 'Мы свяжемся с Вами в ближайшее время.')?>
    </div>
    <div class="fast-order-popup__form-caption">Контактная информация</div>
    <?php echo $this->fastOrderForm?>
  </div>
  <!--/noindex-->
<?php $fastOrder->endPopup()?>
