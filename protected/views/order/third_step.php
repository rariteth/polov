<?php
/**
 * @var BasketController $this
 * @var integer $orderId
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <h1 class="h1 bb half-m"><?php echo Yii::app()->meta->setHeader('Заказ оформлен')?></h1>
</div>

<?php $phonesText = array();?>
<?php foreach(ViewHelper::phones() as $phone) {?>
  <?php $phonesText[] = '<a href="tel:'.$phone->value.$phone->description.'" class="phone-number">'.$phone->value.$phone->description.'</a>';?>
<?php }?>

<?php $defaultText = '<div class="text-container">
  <p class="caption-offset">Ваш заказ был успешно принят и находится в обработке.</p>
  <p class="normal-m caption-offset">
    Номер Вашего заказа: <span class="s30 nn">{orderId}</span>
  </p>
  <p class="extended-m">
    В ближайшее время наш менеджер<br />
    свяжется с Вами для уточнения необходимых нюансов,<br />
    после чего Вы сможете оплатить заказ.<br />
    Благодарим Вас за совершение покупок на {projectName}
  </p>
  {phones}
  <p><a href="{mainUrl}" class="btn white-contour-btn thick-border h31btn p12btn s18 uppercase light">Вернуться на главную</a></p>
</div>';?>

<div class="basket-success">
  <div class="basket-success-inner">
    <div class="basket-success-caption"><span>Ваш заказ</span><span>принят</span></div>
    <?php echo $this->textBlockRegister('Заказ принят', $defaultText, null, array(
      '{projectName}' => Yii::app()->params->project,
      '{orderId}' => $orderId,
      '{mainUrl}' => $this->createUrl('index/index'),
      '{phones}' => count($phonesText) > 0 ? '<p>Вы можете задать вопрос по '.Utils::plural(count($phonesText), 'телефону|телефонам').':</p><p>'.implode('', $phonesText).'</p>' : '',
    ))?>
  </div>
</div>

<?php /*
<script>
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      var $successBlock = $('.basket-success');
      $successBlock.css({
        minHeight: $('.footer').offset().top - $successBlock.offset().top
      });
    });
  });
</script>
*/ ?>