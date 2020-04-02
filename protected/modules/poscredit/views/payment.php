<?php
/** @var string $orderId */
?>
  <div class="order-page order-page--success">
    <div class="wrapper">

      <div class="order-page__caption">
        <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Оплата заказа системой POSCREDIT')?></h1>
      </div>

      <div class="order-success text-container">
        <?php $phonesText = array();?>
        <?php foreach(ViewHelper::phones() as $phone) {?>
          <?php $phonesText[] = '<br><a href="tel:'.$phone->value.$phone->description.'">'.$phone->value.' '.$phone->description.'</a>';?>
        <?php } ?>

        <?php $defaultText = '<p class="bb">Ваш заказ был успешно принят и находится в обработке.</p>
        <p>Номер вашего заказа: <span class="order-success__number">{orderId}</span></p>        
        <p>
          В ближайшее время наш менеджер свяжется с&nbsp;Вами для уточнения необходимых деталей, после чего Вы сможете оплатить заказ.
        </p>
        <p class="order-success__thanks">
          Благодарим Вас за совершение покупок на {projectName}!
        </p>
        {phones}
        <p>
          <a href="{mainUrl}" class="order-success__button">На главную</a>
        </p>';?>

        <?php if( !empty(Yii::app()->params['paymentResultMessage']) ) {?>
          <div class="m25">Статус оплаты: <?php echo Yii::app()->params['paymentResultMessage'];?></div>
        <?php }?>
        <?php echo $this->textBlockRegister('Заказ принят', $defaultText, null, array(
          '{projectName}' => Yii::app()->params->project,
          '{orderId}' => $orderId,//empty($order->getExternalId()) ? $orderId : $order->getExternalId(),
          '{mainUrl}' => $this->createUrl('index/index'),
          '{phones}' => count($phonesText) > 0 ? '<p class="order-success__phones">Вы можете задать вопрос по '.Utils::plural(count($phonesText), 'телефону|телефонам').':'.implode('', $phonesText) : ''.'</p>',
        ))?>

      </div>
    </div>
  </div>



<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>