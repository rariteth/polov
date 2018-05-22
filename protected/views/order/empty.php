<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>

<div class="empty-basket-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="wrapper">
    <?php /* <h1 class="h1"><?php echo Yii::app()->meta->setHeader('Корзина пуста');?></h1> ?> */ ?>

    <div class="text-center">
      <div class="m35">
        <?php echo $this->textBlockRegister('Корзина пуста', 'Корзина пуста')?>
      </div>

      <a class="empty-basket-page--button" href="/">Вернуться на главную</a>
    </div>
  </div>
</div>
