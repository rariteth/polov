<?php
/**
 * @var OrderController $this
 * @var integer $orderId
 * @var \argilla\order\domains\Order $order
 */
?>

<div class="order-page order-success">
  <div class="order-page__wrapper wrapper">
    <?php /*
    <button class="mobile-back-link js-history-back only-small-mobile">Назад</button>
    */ ?>

    <div class="order-page__content">
      <h1 class="supercaption">
        <?php echo Yii::app()->meta->setHeader('Ваш заказ оплачен')?>
      </h1>

      <?php $phonesText = array();?>
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <?php $phonesText[] = '<br><a href="tel:'.$phone->value.$phone->description.'" data-event="click" data-event-name="clicktel">'.$phone->value.' '.$phone->description.'</a>';?>
      <?php } ?>

      <?php $defaultText = '<p class="order-sucess__subcaption">
          Благодарим Вас за&nbsp;оплату заказа!
        </p>
        {phones}
        <p>
          <a href="{mainUrl}" class="order-success__button">Вернуться на главную</a>
        </p>';?>

        <?php echo $this->textBlockRegister('Заказ оплачен', $defaultText, null, array(
          '{projectName}' => Yii::app()->params->project,
          '{mainUrl}' => $this->createUrl('index/index'),
          '{phones}' => count($phonesText) > 0 ? '<p class="order-success--phones">Если у Вас остались вопросы, свяжитесь с нами по '.Utils::plural(count($phonesText), 'телефону|телефонам').':'.implode('', $phonesText) : ''.'</p>',
        ))?>
    </div>
  </div>
</div>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('order-critical.css')?>
