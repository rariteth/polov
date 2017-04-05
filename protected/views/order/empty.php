<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>

  <div class="text-center">
    <h1 class="lightest-grey s33 uppercase m35 opensans"><?php echo Yii::app()->meta->setHeader('Корзина пуста');?></h1>

    <div class="m35">
      <?php echo $this->textBlockRegister('Корзина пуста', 'Корзина пуста')?>
    </div>

    <a class="btn s15 bb uppercase" href="">Вернуться на главную</a>
  </div>
</div>