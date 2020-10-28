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
        <div class="fast-order-popup__product-article">
          Арт. 10119
        </div>
      </div>
      <div class="fast-order-popup__product-price">
        <div class="old-price">1 999 руб.</div>
        <div class="price">1 699 руб.</div>
      </div>
    </div>
  <?php $fastOrder->endTemplate()?>

  <div class="fast-order-popup__form">
    <div id="<?php echo $fastOrder->successMessageId?>" style="display: none">
      <?php echo $this->textBlockRegister('Успешный быстрый заказ', 'Мы свяжемся с Вами в ближайшее время.')?>
    </div>
    <div class="fast-order-popup__form-caption">Контактная информация</div>
    <?php echo $this->fastOrderForm?>
    <?php /*
    <form class="form one-column-form fast-order-form" action="/" method="post">
      <div class="form-row">
        <div class="form-field">
          <input type="text" class="inp" placeholder="Имя получателя" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-field">
          <input type="tel" class="inp" placeholder="Телефон для связи*" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-field">
          <input type="email" class="inp" placeholder="Email" />
        </div>
      </div>
      <div class="form-hint">
        Нажимая кнопку Оформить заказ, я подтверждаю, что ознакомлен и согласен с Политикой конфиденциальности и даю письменное согласие на обработку своих персональных данных
      </div>
      <div class="form-submit">
        <button class="submit-button">Оформить заказ</button>
      </div>
    </form>
    */?>
  </div>
  <!--/noindex-->
<?php $fastOrder->endPopup()?>
