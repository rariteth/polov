<?php
/**
 * @var BasketController $this
 * @var integer $orderId
 * @var string|null $paymentResultMessage
 */
?>

<div class="order-success-page">
  <?php /* $phonesText = array();?>
  <?php foreach(ViewHelper::phones() as $phone) {?>
    <?php $phonesText[] = '<p class="m45" style="font-size:44px;margin-top:15px"><span class="blue">'.$phone->value.'</span> '.$phone->description.'</p>';?>
  <?php } */ ?>

  <?php $defaultText = '<p class="order-success-page--caption">Ваш заказ<br class="only-mobile" /> был принят</p>
    <p class="order-success-page--number-caption">номер вашего заказа</p>
    <p class="order-success-page--number">{orderId}</p>
    <p class="order-success-page--text">
      В ближайшее время наш менеджер свяжется с Вами<br>
      для уточнения необходимых деталей.<br>
      Благодарим Вас за покупку на нашем сайте!
    </p>
    <a href="{mainUrl}" class="order-success-page--button">Вернуться на главную</a>';?>

  <div class="order-success-page--content">

    <?php if( !empty(Yii::app()->params['paymentResultMessage']) ) {?>
      <div class="m25">Статус оплаты: <?php echo Yii::app()->params['paymentResultMessage'];?></div>
    <?php }?>
    <?php echo $this->textBlockRegister('Заказ принят', $defaultText, null, array(
      // '{projectName}' => Yii::app()->params->project,
      '{orderId}' => $orderId,
      '{mainUrl}' => $this->createUrl('index/index'),
      // '{phones}' => count($phonesText) > 0 ? '<p class="s17">Вы можете задать вопрос по '.Utils::plural(count($phonesText), 'телефону|телефонам').':</p>'.implode('', $phonesText) : '',
    ))?>


  </div>
</div>


