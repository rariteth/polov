<?php
/**
 * @var FController $this
 */
?>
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