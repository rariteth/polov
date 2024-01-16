<?php
/**
 * @var FController $this
 * @var Info $model
 * @var array $_data_
 */
?>

<div class="info-page about-page">
  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>

    <h1 class="caption info-page__caption"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>

    <?php echo $model->content;?>

    <?php $this->renderPartial('_form_feedback', $_data_);?>
  
    <?php $this->renderPartial('/review/_view_items', ['data' => $_data_]);?>
    
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var $aside = $('.js-about-fixed-image');

    if ($aside.length && $(window).width() > 812) {
      // var PANEL_OFFSET_TOP = IS_TABLET_WIDTH ? 5 + $('.header').height() : 25;
      var PANEL_OFFSET_TOP = $('.header').height();
      var PANEL_OFFSET_BOTTOM = 25;
      var $container = $aside.parent();
      var asideHeight = $aside.outerHeight() + PANEL_OFFSET_BOTTOM;
      var asidePosition = $aside.offset().top;
      var bottomLimit = $container.offset().top + $container.height();
      var maxOffset = bottomLimit - asideHeight;

      $(window).on('resize', function() {
        asideHeight = $aside.outerHeight() + PANEL_OFFSET_BOTTOM;
        asidePosition = $aside.offset().top;
        bottomLimit = $container.offset().top + $container.height();
        maxOffset = bottomLimit - asideHeight;
      });

      $(window).on('scroll.image-scroll', function() {
        var scroll_top = $(window).scrollTop();
        var offset = scroll_top - asidePosition + PANEL_OFFSET_TOP;

        if (offset < 0) {
          $aside.css('top', 0);
        } else if (offset >= 0) {
          if (scroll_top < maxOffset - PANEL_OFFSET_TOP) {
            $aside.css('top', offset);
          } else {
            $aside.css('top', maxOffset - asidePosition);
          }
        }
      });
    }
  });
</script>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('info-critical.css')?>
<?php Yii::app()->css->head('about-critical.css')?>
