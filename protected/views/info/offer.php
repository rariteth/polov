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

<div class="partners-page offer">

  <div class="partners-page--top">
    <div class="wrapper wide">
      <div class="partners-page--top-caption">
        Закроем <span>любые</span> потребности<br>
        <span>вашей компании</span> в алкогольной продукции
      </div>
    </div>
  </div>

  <div class="partners-page--section-1">
    <div class="wrapper info-text-container">
      <div class="info--caption">Оставьте заявку личному менеджеру</div>
      Наши консультанты помогут выбрать наиболее<br>
      соответствующий вкусам или поводу алкоголь из всего<br>
      многообразия, представленного на российском рынке,<br>
      и купить его по самой выгодной цене
    </div>
  </div>

  <div class="partners-page--form-section">
    <div class="wrapper">
      <?php $this->renderPartial('/form/_offer', ['model' => new FormPartner()]) ?>
    </div>
  </div>

</div>
