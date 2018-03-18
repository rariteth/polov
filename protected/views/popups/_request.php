<?php
/**
 * @var FController $this
 */
?>
<?php $requestProduct = $this->basket->ui->getRequestUI();?>
<?php $requestProduct->beginPopup(['class' => 'popup fast-order-popup'])?>
  <!--noindex-->
<?php echo $requestProduct->buttonClose(['class' => 'popup--close']);?>

  <div class="fast-order-popup--layout">
    <?php $requestProduct->beginTemplate()?>
    <div class="fast-order-popup--info">
      <div class="fast-order-popup--pic">
        <a href="{url}"><img src="{img}" alt="" /></a>
      </div>
      <div class="fast-order-popup--name"><a href="{url}">{name}</a></div>
      <?php // <div class="fast-order-popup--price">{price}</div> ?>
    </div>
    <?php $requestProduct->endTemplate()?>

    <div class="fast-order-popup--right">
      <div class="fast-order-popup--caption">Форма заявки</div>
      <div id="<?php echo $requestProduct->successMessageId?>" style="display: none">
        <?php echo $this->textBlockRegister('Успешный запрос', 'Запрос успешно отправлен.')?>
      </div>
      <?php echo $this->getRequestForm()->render()?>
    </div>
  </div>

  <!--/noindex-->
<?php $requestProduct->endPopup()?>