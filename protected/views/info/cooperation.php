<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var InfoController $this
 * @var Info $model
 */
?>

<div class="wrapper">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<?php /*
  <h1 class="h1 light m20"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <div class="text-container m20">
    <?php echo $model->content?>
  </div>
*/ ?>

<div class="wrapper">
  <div class="cooperation-page">
    <div class="cooperation-page--group">
      <a class="cooperation-page--item partners-item" href="<?php echo $this->createUrl('info/index', ['url' => 'partners']) ?>">
        <span>Партнерам</span>
      </a>
      <a class="cooperation-page--item suppliers-item" href="<?php echo $this->createUrl('info/index', ['url' => 'suppliers']) ?>">
        <span>Поставщикам</span>
      </a>
    </div>
    <a class="cooperation-page--item offer-item" href="<?php echo $this->createUrl('info/index', ['url' => 'offer']) ?>">
      <span>Корпоративные предложения</span>
    </a>
  </div>
</div>
