<?php
/**
 * @var FController $this
 */
?>
<?php $dumpOrder = $this->basket->ui->getDumpOrderUI();?>
<?php $dumpOrder->beginPopup(['class' => 'popup product-card__availability-popup'])?>
  <div class="popup__inner">
    <?php echo $dumpOrder->buttonClose(['class' => 'popup__close']);?>
    <div class="popup__title">Узнать о наличии</div>
  
    <?php $dumpOrder->beginTemplate()?>
    <div></div>
    <?php $dumpOrder->endTemplate()?>
    
    <div id="<?php echo $dumpOrder->successMessageId?>" style="display: none">
      <div class="m7 s20">Ваша заявка принята.</div><div class="m7 s20">Наш менеджер свяжется с вами в ближайшее время.</div>
    </div>
    <?php  echo DumpFormController::getFormDump()?>
  </div>
<?php $dumpOrder->endPopup()?>