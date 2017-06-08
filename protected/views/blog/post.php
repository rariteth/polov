<?php
/**
 * @var BlogController $this
 * @var BlogPost $model
 * @var FActiveDataProvider $recentPosts
 */
?>
<section id="main">
  <div class="wrapper wide not-mobile">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="blog--header" style="background-image: url('<?php echo $model->getImage('main') ?>')">
    <div class="wrapper">
      <div class="blog-header--section">

        <div class="section--icon">
          <img src="<?php echo $model->section->getImage('icon') ?>" alt="" />
        </div>
        <?php echo $model->section->name ?>

      </div>
      <div class="blog-header--caption">
        <?php echo Yii::app()->meta->setHeader($model->name)?>
      </div>
      <div class="blog-header--subcaption">
        <?php echo $model->subcaption?>
      </div>
      <div class="blog-header--stats">

        <div class="stat-item views"><?php echo $model->views ?></div>
        <div class="stat-item comments cackle-comment-count" data-cackle-channel="<?php echo BlogHelper::commentChannel($model->id)?>"></div>
        <div class="stat-item time"><?php echo $model->time_read ?></div>

      </div>
      <div class="blog-header--date">
        Опубликовано <time datetime="<?php echo $model->getFormatDate('Y-m-d')?>"><?php echo $model->getFormatDate()?></time>
      </div>
      <div class="blog-header--share">
        <script src="//yastatic.net/es5-shims/0.0.2/es5-shims.min.js"></script>
        <script src="//yastatic.net/share2/share.js"></script>
        <div class="ya-share2" data-services="facebook,vkontakte" data-counter data-bare></div>
      </div>
    </div>
  </div>

  <div class="blog--content">
    <div class="text-wrapper">
      <?php $this->renderPartial('_nav') ?>
      <div class="blog--author">
        <div class="blog-author--pic"><img src="<?php echo $model->author->image ?>" alt="" /></div>
        <div class="blog-author--name"><?php echo $model->author->name ?></div>
        <div class="blog-author--description"><?php echo $model->author->department ?></div>
      </div>
      <div class="text-container">
        <?php echo $model->content?>
      </div>
    </div>
  </div>

  <div class="blog--scroll-top">
    <a href="#main" class="js-scroll-to"></a>
  </div>

  <?php //* ?>
  <div class="blog--sharing">
    <div class="text-wrapper">
      <div class="blog-sharing--caption">Поделиться статьей</div>
      <div class="blog-sharing--body">
        <div class="ya-share2" data-services="facebook,vkontakte,odnoklassniki,twitter,gplus" data-counter data-bare
          data-image="<?php echo $this->ogTags['og:image']?>"
          data-title="<?php echo $this->ogTags['og:title'] ?>"
          data-description="<?php echo $this->ogTags['og:description']?>"
          ></div>
      </div>
    </div>
  </div>
 <?php //*/ ?>

  <?php //* ?>
  <div class="blog--comments">
    <div class="text-wrapper">
      <div class="blog-comments--caption">Комментировать статью</div>

      <div id="mc-container"></div>
      <script type="text/javascript">
        cackle_widget.push({widget: 'Comment', id: <?php echo BlogHelper::CACKLE_WIDGET_ID ?>, channel: '<?php echo BlogHelper::commentChannel($model->id); ?>'});
      </script>
    </div>
  </div>
  <?php //*/ ?>

  <?php //* ?>
  <div class="blog blog--other">
    <div class="blog-wrapper">
      <div class="blog-other--caption">Другие статьи</div>

      <div class="blog--list">
        <?php $this->widget('FListView', array(
          'dataProvider' => $recentPosts,
          'itemView' => '_view',
          'template' => '{items}',
          'htmlOptions' => array('class' => ''),
          'pagerCssClass' => 'pager fr',
        ));
        ?>
      </div>
    </div>
  </div>
  <?php //*/?>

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