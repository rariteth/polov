<?php
/**
 * @var BasketController $this
 * @var integer $orderId
 * @var string $paymentBlock
 */
?>
<div class="wrapper">
  <?php $this->renderOverride('_breadcrumbs');?>

  <?php $phonesText = array();?>
  <?php foreach(ViewHelper::phones() as $phone) {?>
    <?php $phonesText[] = '<p style="font-size:36px;margin-top:15px"><span>'.$phone->value.'</span> <span class="s16">('.$phone->description.')</span></p>';?>
  <?php }?>

  <?php $defaultText = '

  <div class="order-success">
    <h1 class="heading-1 m20">Спасибо за то, что выбрали нас!</h1>
    <p>Номер вашего заказа: <span class="order-success--number">{orderId}</span></p>
    <p>
      Заказ оплачен
    </p>
    <br>
    <div class="foggy foggy_a">
      <div class="foggy-layer_1"></div>
      <div class="foggy-layer_2"></div>
      <div class="foggy-layer_3"></div>
    </div>
    <img src="/i/basket-final-image.jpg" class="order-success--image" alt="" />
  </div>

';?>

  <?php $blockName = trim('Заказ оплачен ' . ( $paymentBlock ?: '')) ?>
  <?php echo $this->textBlockRegister($blockName, $defaultText, null, array(
    '{projectName}' => Yii::app()->params->project,
    '{orderId}' => $orderId,
    '{mainUrl}' => $this->createUrl('index/index'),
    '{phones}' => count($phonesText) > 0 ? '<p class="s17">Вы можете задать вопрос по '.Utils::plural(count($phonesText), 'телефону|телефонам').':</p>'.implode('', $phonesText) : '',
  ))?>

</div>
