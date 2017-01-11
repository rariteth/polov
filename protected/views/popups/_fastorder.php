<?php
/**
 * @var FController $this
 */
?>
<?php $this->basket->ui->beginFastOrderPopup(array('class' => 'one-click-popup popup'))?>
  <!--noindex-->
    <span class="popup--close js-popup-close"></span>
    <?php $this->basket->ui->beginTemplate()?>
    <div class="normal-m">
      <div class="uppercase bb">Заказ в 1 клик</div>
      <div class="s12">{titleText}</div>
    </div>
    <?php $this->basket->ui->endTemplate()?>

    <?php /*
    <?php $this->basket->ui->beginTemplate()?>
      <div class="fast-order-info m30">
        <div class="fast-order-pic">
          <a href="{url}"><img src="{img}" alt="" /></a>
        </div>
        <div class="fast-order-name"><a href="{url}">{name}</a></div>
        <div class="fast-order-price">{price}</div>
      </div>
    <?php $this->basket->ui->endTemplate()?>
    */ ?>

    <div id="<?php echo $this->basket->ui->fastOrderFormSuccessId?>" style="display: none">
      <?php echo $this->textBlockRegister('Успешный быстрый заказ', 'Заказ успешно отправлен')?>
    </div>
    <?php echo $this->fastOrderForm?>
  <!--/noindex-->
<?php $this->basket->ui->endFastOrderPopup()?>