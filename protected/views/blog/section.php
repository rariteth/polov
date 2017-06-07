<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @var BlogController $this
 * @var FActiveDataProvider $dataProvider
 * @var BlogSection $model
 */
?>
<section id="main">
  <div class="wrapper wide not-small-mobile">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="blog-top">
    <div class="wrapper">
      <h1 class="blog-top--caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

      <div class="blog-top--text"><?php echo $model->notice ?></div>

      <?php /* / ?>
      <div class="blog-top--subscription">
        <form class="form subscription-form">
          <input type="text" class="inp" placeholder="Ваш e-mail" />
          <button class="submit-btn">Подписаться</button>
        </form>
      </div>
      <?php // */ ?>
    </div>
  </div>

  <div class="blog">
    <div class="blog-wrapper">

      <?php $this->renderPartial('_nav') ?>

      <div class="blog--list">
        <?php
        /**
         * @var FListView $listView
         */
        $listView = $this->widget('FListView', array(
          'dataProvider' => $dataProvider,
          'itemView' => '_view',
          'template' => '{items}',
          'htmlOptions' => array('class' => ''),
          'pagerCssClass' => 'pager fr',
        )); ?>

        <div class="nofloat m20">
          <?php $listView->renderPager()?>
        </div>

      </div>
    </div>
  </div>


  <?php /*/ ?>
  <div class="blog-bottom--subscription">
    <div class="wrapper">
      <form class="form subscription-form">
        <input type="text" class="inp" placeholder="Ваш e-mail" />
        <button class="submit-btn">Подписаться на рассылку</button>
      </form>
    </div>
  </div>
  <?php //*/ ?>
</section>
