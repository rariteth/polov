<?php
/**
 * @var FController $this
 */
?>
<?php /*
<?php $fastOrder = $this->basket->ui->getFastOrderUI();?>
<?php $fastOrder->beginPopup(['class' => 'popup fast-order-popup'])?>
  <!--noindex-->
  <?php echo $fastOrder->buttonClose(['class' => 'popup--close']);?>

  <div class="fast-order-popup--layout">
    <?php $fastOrder->beginTemplate()?>
    <div class="fast-order-popup--info">
      <div class="fast-order-popup--pic">
        <a href="{url}"><img src="{img}" alt="" /></a>
      </div>
      <div class="fast-order-popup--name"><a href="{url}">{name}</a></div>
      <?php // <div class="fast-order-popup--price">{price}</div> ?>
    </div>
    <?php $fastOrder->endTemplate()?>

    <div class="fast-order-popup--right">
      <div class="fast-order-popup--caption">Быстрый заказ</div>
      <div id="<?php echo $fastOrder->successMessageId?>" style="display: none">
        <?php echo $this->textBlockRegister('Успешный быстрый заказ', 'Мы свяжемся с Вами в ближайшее время.')?>
      </div>
      <?php echo $this->fastOrderForm?>
    </div>
  </div>

  <!--/noindex-->
<?php $fastOrder->endPopup()?>
*/ ?>

<div class="popup fast-order-popup" id="fast-order-popup">
  <button class="popup--close js-close-popup"></button>
  <div class="popup--caption"><span>Быстрый заказ</span></div>

  <div class="fast-order-popup--content">
    <div class="fast-order-popup--description">
      <a href="" class="fast-order-popup--image">
        <img src="/f/product/pre_rectangle.jpg" alt="" />
      </a>
      <div class="fast-order-popup--article">
        <a href="">Арт. OP22208</a>
      </div>
    </div>

    <div class="fast-order-popup--form">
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
            <input type="email" class="inp" placeholder="Email*" />
          </div>
        </div>
        <div class="form-hint">
          Нажимая кнопку Оформить заказ, я подтверждаю, что ознакомлен и согласен с Политикой конфиденциальности и даю письменное согласие на обработку своих персональных данных
        </div>
        <div class="form-submit">
          <button class="submit-button">Оформить заказ</button>
        </div>
      </form>
    </div>
  </div>
</div>
