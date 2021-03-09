<?php
/**
 * @var FavoriteController $this
 * @var FActiveDataProvider $dataProvider
 */
?>
<?php
$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'remove') {
    $('#list-block').replaceWith($(response).find('#list-block'));
    $('body').trigger('yiiListViewUpdated');
  }
")); ?>

  <div class="favorite-page">
    <div class="wrapper">
      <?php $this->renderPartial('/_breadcrumbs'); ?>
    </div>

    <div class="wrapper">
      <div class="favorite-page__header">
        <h1 class="favorite-page__caption subcaption">
          <?php echo Yii::app()->meta->setHeader('Избранное') ?>
        </h1>

        <button class="favorite-page__clear-button">
          <a href="<?php echo $this->createUrl('favorite/clear'); ?>" class="clear-button">
            <i class="icon"><?php echo file_get_contents(dirname(__DIR__, 3).'/i/remove-icon.svg'); ?></i>
            Очистить
          </a>
        </button>

        <script language="JavaScript">
          document.addEventListener('DOMContentLoaded', function() {
            $('.clear-button').on('click', function(e) {
              e.preventDefault();
              var self = this;
              alertify.confirm('Вы действительно хотите очистить "избранное"?', function(answer) {
                if (answer) {
                  window.location.href = $(self).attr('href');
                }
              });
            });
          });
        </script>

      </div>
    </div>

    <div class="wrapper" id="list-block">

      <?php if( $dataProvider->totalItemCount > 0 ) { ?>
        <?php $this->widget('FListView', [
          'id' => 'favorite-list',
          'itemsCssClass' => 'vitrine',
          'dataProvider' => $dataProvider,
          'sorterTemplate' => '_sorting',
          'itemView' => '/product/_product_block',
          'skin' => ['isFavorite' => 1],
          'pager' => [
            'class' => 'FLinkPager',
            'maxButtonCount' => 100,
          ]]);
        ?>
      <?php } else { ?>
        <div class="text-center m35">
          В избранном нет товаров
        </div>
      <?php } ?>

    </div>

  </div>

<?php $this->renderOverride('_subscribe', $_data_); ?>

<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('favorite-critical.css') ?>
<?php Yii::app()->css->head('vitrine-critical.css') ?>