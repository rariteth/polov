<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var InfoController $this
 * @var Info $model
 */
?>

<div class="wrapper nofloat">

  <?php $this->renderPartial('_menu', ['menu' => $model->getSiblingsMenu()]);?>

  <section id="main">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="uppercase m10"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

    <div class="text-container m20">
      <?php echo $model->content?>
    </div>
  </section>

  <?php $this->renderPartial('/form/_partner', ['model' => new FormPartner()]) ?>
</div>