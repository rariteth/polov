<?php
use \argilla\modules\abandonedCart\components\AbandonedCartService;
$model = AbandonedCartService::getInstance()->getModel()
?>
<?php if( $model->enabled ) {?>
<div class="promocode-float js-promocode-float" data-inactive-time="<?php echo $model->getTimeShowSeconds();?>">
  <button class="promocode-float__close js-close-promocode-float"></button>
  <div class="promocode-float__caption">
    <?php echo $model->header;?>
  </div>
  <div class="promocode-float__text">
    <?php echo $model->text;?>

  </div>
  <div class="promocode-float__code js-copy"><span class="js-code"><?php echo AbandonedCartService::getInstance()->getPromoCodeModel()->code;?></span><span class="promocode-float__copy">Скопировать промокод</span></div>
  <div class="promocode-float__timer timer js-promocode-timer" data-timer="<?php echo $model->getTimeSeconds();?>">
    <div class="timer__tile timer__tile--minutes js-promocode-timer-minutes"></div>
    <div class="timer__separator"></div>
    <div class="timer__tile timer__tile--seconds js-promocode-timer-seconds"></div>
  </div>
</div>
<?php }?>