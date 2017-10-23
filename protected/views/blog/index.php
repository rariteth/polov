<?php
/**
 * @var $this BlogController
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
      <h1 class="blog-top--caption"><?php echo Yii::app()->meta->setHeader('Блог kupimvamvino')?></h1>

      <div class="blog-top--text">
        <?php echo $this->textBlockRegister('blog.intro', '<p>
          В нашем блоге мы публикуем статьи<br>
          о вине, виноделии, истории, кулинарии и путешествиях.
        </p>
        <p>
          <a href=".blog-bottom--subscription" class="js-scroll-to">Подпишитесь на рассылку</a>, чтобы не пропустить<br>
          новые статьи про вино и специальные акции<br>
          только для подписчиков блога.<br>
          Не спамим, присылаем одно письмо в неделю.
        </p>') ?>
      </div>

      <?php /*/ ?>
      <div class="blog-top--subscription">
        <form class="form subscription-form">
          <input type="text" class="inp" placeholder="Ваш e-mail" />
          <button class="submit-btn">Подписаться</button>
        </form>
      </div>
      <?php //*/ ?>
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

  <?php $this->renderPartial('_set_links') ?>

  <?php $this->renderPartial('_sets') ?>

  <?php //*/ ?>
  <div class="blog-bottom--subscription">
    <div class="wrapper">
      <?php echo $this->getSubscribeForm()->render() ?>
    </div>
  </div>
  <?php //*/ ?>
</section>