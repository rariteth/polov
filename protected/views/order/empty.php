<?php
/**
 * @var BasketController $this
 * @var array $_data_
 */
?>
<div class="wrapper normal-m">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 bb double-m"><?php echo Yii::app()->meta->setHeader('Корзина пуста');?></h1>

  <div class="double-m">
    <?php echo $this->textBlockRegister('Корзина пуста', 'Корзина пуста')?>

    <?php if( Yii::app()->request->isAjaxRequest ) {?>
      <script language="JavaScript">
        if( $('.basket-second-step').length )
          $('.basket-second-step').remove();
      </script>
    <?php }?>
  </div>

  <a class="btn green-btn h33btn p25btn s15 uppercase" href="<?php echo $this->createUrl('index/index')?>">Вернуться на главную</a>
</div>