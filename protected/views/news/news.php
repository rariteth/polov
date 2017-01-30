<?php
/**
 * @var $this NewsController
 * @var $model News
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 bb normal-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

  <article class="news extended-m">
    <div class="news--content">
      <?php if( $model->section_id == NewsSection::ID_NEWS ) {?>
        <time datetime="<?php echo $model->getFormatDate('Y-m-d')?>" class="news--date"><?php echo $model->getFormatDate()?></time>
      <?php }?>

      <div class="text-container">
        <?php echo $model->content?>
      </div>
    </div>

    <?php if( $model->image && !$model->isDefault() ) { ?>
      <div class="news--image">
        <img src="<?php echo $model->image?>" alt="" />
      </div>
    <?php } ?>
  </article>

  <div class="extended-m group news-controls">
    <a href="<?php echo $this->createUrl('news/section', array('partition' => $model->partition->url, 'section' => $model->section->url));?>" class="all-news-link fr btn black-contour-btn thick-border h31btn p15btn s14 uppercase light">Все <?php echo mb_strtolower($model->section->name)?></a>

    <?php /* ?>
    <div class="news-nav">
      <a href="" class="btn black-contour-btn thick-border prev-btn h31btn p12btn s14 uppercase light">Предыдущая новость</a>
      <a href="" class="btn black-contour-btn thick-border next-btn h31btn p12btn s14 uppercase light">Следующая новость</a>
    </div>
    <?php */ ?>
  </div>
</div>