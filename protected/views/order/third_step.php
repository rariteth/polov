<?php
/**
 * @var OrderController $this
 * @var integer $orderId
 * @var \argilla\order\domains\Order $order
 */
?>

<div class="order-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="order-page--caption">
    <span><?php echo Yii::app()->meta->setHeader('Ваш заказ принят')?></span>
  </h1>

  <div class="wrapper">
    <div class="order-success">
      <?php $phonesText = array();?>
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <?php $phonesText[] = '<br><a href="tel:'.$phone->value.$phone->description.'">'.$phone->value.' '.$phone->description.'</a>';?>
      <?php } ?>

      <?php $defaultText = '<p>Ваш заказ был успешно принят и находится в обработке.</p>
        <p>Номер вашего заказа: <span class="order-success--number">{orderId}</span></p>
        <p>
          В ближайшее время наш менеджер<br>
          свяжется с Вами для уточнения необходимых деталей.<br>
          после чего Вы сможете оплатить заказ.
        </p>
        <p class="order-success--thanks">
          Благодарим Вас<br>
          за совершение покупок на {projectName}!
        </p>
        {phones}
        <p>
          <a href="{mainUrl}" class="order-success--button">Вернуться на главную</a>
        </p>';?>

        <?php if( !empty(Yii::app()->params['paymentResultMessage']) ) {?>
          <div class="m25">Статус оплаты: <?php echo Yii::app()->params['paymentResultMessage'];?></div>
        <?php }?>
        <?php echo $this->textBlockRegister('Заказ принят', $defaultText, null, array(
          '{projectName}' => Yii::app()->params->project,
          '{orderId}' => empty($order->getExternalId()) ? $orderId : $order->getExternalId(),
          '{mainUrl}' => $this->createUrl('index/index'),
          '{phones}' => count($phonesText) > 0 ? '<p class="order-success--phones">Вы можете задать вопрос по '.Utils::plural(count($phonesText), 'телефону|телефонам').':'.implode('', $phonesText) : ''.'</p>',
        ))?>

    </div>
  </div>
</div>


