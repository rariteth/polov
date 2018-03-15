<?php
/**
 * @var FController $this
 */
?>
<?php $this->basket->beginFastOrderPopup(array('class' => 'fast-order-popup popup'))?>
  <!--noindex-->
    <button class="popup--close js-close-popup"></button>

    <div class="fast-order-popup--layout">
      <?php $this->basket->beginTemplate()?>
        <div class="fast-order-popup--info">
          <div class="fast-order-popup--pic">
            <a href="{url}"><img src="{img}" alt="" /></a>
          </div>
          <div class="fast-order-popup--name"><a href="{url}">{name}</a></div>
          <?php // <div class="fast-order-popup--price">{price}</div> ?>
        </div>
      <?php $this->basket->endTemplate()?>

      <div class="fast-order-popup--right">
        <div class="fast-order-popup--caption">Быстрый заказ</div>
        <div id="<?php echo $this->basket->fastOrderFormSuccessId?>" style="display: none">
          <?php echo $this->textBlockRegister('Успешный быстрый заказ', 'Заказ успешно отправлен')?>
        </div>
        <?php echo $this->fastOrderForm?>
      </div>
    </div>
  <!--/noindex-->
<?php $this->basket->endFastOrderPopup()?>
