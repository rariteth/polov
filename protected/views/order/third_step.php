<?php
/**
 * @var BasketController $this
 * @var integer $orderId
 */
?>
<div class="wrapper wide">
  <?php $this->renderOverride('_breadcrumbs');?>

  <div class="basket--group">
    <section class="basket--content">
      <div class="basket--header">
        <h1 class="h1 light"><?php echo Yii::app()->meta->setHeader('Ваша корзина')?></h1>

        <ul class="basket--steps">
          <li>
            <span>Шаг 1: Выбор товара</span>
          </li>
          <li>
            <span>Шаг 2: Выбор способа оплаты и доставки</span>
          </li>
          <li class="active">
            <span>Заказ оформлен</span>
          </li>
        </ul>
      </div>
    </section>
  </div>

  <section class="basket--success">
    <div class="inner">

      <?php $phonesText = array();?>
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <?php $phonesText[] = '<span class="s30 medium">'.$phone->value.' '.$phone->description.'</span>';?>
      <?php }?>

      <?php $defaultText = '<div class="text-container">
        <div class="basket-success--caption">Ваша заявка принята</div>
        <p>
          Ваш заказ успешно принят и находится в обработке
        </p>
        <p class="s16 bb">
          Номер Вашего заказа: {orderId}
        </p>
        <p>
          В ближайшее время наш менеджер свяжется с Вами для уточнения нюансов
        </p>
        {phones}
      </div>';?>

      <?php echo $this->textBlockRegister('Заказ принят', $defaultText, null, array(
        '{projectName}' => Yii::app()->params->project,
        '{orderId}' => $orderId,
        '{mainUrl}' => $this->createUrl('index/index'),
        '{phones}' => count($phonesText) > 0 ? '<p class="s20 bb">Вы можете задать вопросы по '.Utils::plural(count($phonesText), 'телефону|телефонам').'<br>'.implode('', $phonesText).'</p>' : '',
      ))?>

    </div>

    <a href="<?php echo $this->createUrl('index/index')?>" class="basket-success--back-link">Вернуться на главную</a>
  </section>
</div>