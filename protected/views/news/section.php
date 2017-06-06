<?php
/**
 * @var $this NewsController
 * @var $section NewsSection
 * @var $dataProvider FActiveDataProvider
 */
?>

<section id="main">
  <div class="wrapper wide not-small-mobile">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="blog-top">
    <div class="wrapper">
      <h1 class="blog-top--caption"><?php echo Yii::app()->meta->setHeader($section->name)?></h1>

      <div class="blog-top--text">
        <?php echo $section->notice?>
      </div>

      <?php /*?>
      <div class="blog-top--subscription">
        <form class="form subscription-form">
          <input type="text" class="inp" placeholder="Ваш e-mail" />
          <button class="submit-btn">Подписаться</button>
        </form>
      </div>
      <?php */?>
    </div>
  </div>

  <div class="blog">
    <div class="blog-wrapper">
      <?php /*
      <div class="blog--sections">
        <div class="blog-sections--caption">Рубрики</div>
        <div class="blog-sections--list">
          <div class="item">
            <a href="">
              <span class="item--pic"><img src="/i/blog/section-icon-1.png" alt="" /></span>
              Выбор вина (4)
            </a>
          </div>
          <div class="item">
            <a href="">
              <span class="item--pic"><img src="/i/blog/section-icon-1.png" alt="" /></span>
              Употребление вина (4)
            </a>
          </div>
          <div class="item">
            <a href="">
              <span class="item--pic"><img src="/i/blog/section-icon-1.png" alt="" /></span>
              Истрии (3)
            </a>
          </div>
          <div class="item">
            <a href="">
              <span class="item--pic"><img src="/i/blog/section-icon-1.png" alt="" /></span>
              Винные советы (5)
            </a>
          </div>
        </div>
      </div>
      */ ?>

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

  <?php /*
  <div class="blog-bottom--subscription">
    <div class="wrapper">
      <form class="form subscription-form">
        <input type="text" class="inp" placeholder="Ваш e-mail" />
        <button class="submit-btn">Подписаться на рассылку</button>
      </form>
    </div>
  </div>
  */ ?>
</section>