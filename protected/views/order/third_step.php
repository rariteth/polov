<?php
/**
 * @var OrderController $this
 * @var integer $orderId
 * @var \argilla\order\domains\Order $order
 */
?>

<div class="order-page order-success">
  <div class="order-page__wrapper wrapper">
    <button class="mobile-back-link js-history-back only-small-mobile">Назад</button>

    <div class="order-page__content">
      <h1 class="supercaption">
        <?php echo Yii::app()->meta->setHeader('Ваш заказ оформлен')?>
      </h1>

      <?php $phonesText = array();?>
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <?php $phonesText[] = '<br><a href="tel:'.$phone->value.$phone->description.'" data-event="click" data-event-name="clicktel">'.$phone->value.' '.$phone->description.'</a>';?>
      <?php } ?>

      <?php $defaultText = '<p class="order-sucess__subcaption">Ваш заказ был успешно принят и&nbsp;находится в&nbsp;обработке.</p>
        <p>Номер вашего заказа: <span class="order-success__number">{orderId}</span></p>
        <p>
          В&nbsp;ближайшее время наш менеджер свяжется с&nbsp;Вами для уточнения необходимых деталей, после чего&nbsp;Вы сможете оплатить заказ.
        </p>
        <p class="order-success__thanks">
          Благодарим Вас за&nbsp;совершение покупок в&nbsp;магазине ПОЛОВЪ.
        </p>
        <p>
          <a href="{mainUrl}" class="order-success__button">Вернуться на главную</a>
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

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>
