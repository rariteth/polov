<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var InfoController $this
 * @var Info $model
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<?php /*
  <h1 class="h1 light m20"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <div class="text-container m20">
    <?php echo $model->content?>
  </div>
*/ ?>

<div class="partners-page partners">

  <div class="partners-page--top">
    <div class="wrapper wide">
      <div class="partners-page--top-caption">Мы открыты<br> к взаимодействиям</div>
      <div class="partners-page--top-text">
        ...в сфере маркетинга (создание совместных продуктов, реклама, PR и т.д.), обеспечения операционной деятельности, развития сети продаж и других направлений с партнерами из&nbsp;любых сфер, практикующими схожие с нами подходы к ведению бизнеса
      </div>
    </div>
  </div>

  <div class="partners-page--form-section">
    <div class="wrapper">
      <?php $this->renderPartial('/form/_partner', ['model' => new FormPartner()]) ?>
    </div>
  </div>

</div>
