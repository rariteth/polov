<?php
/**
 * @var FavoriteController$this
 * @var FArrayDataProvider $dataProvider
 */

$isEmpty = ($dataProvider->totalItemCount <= 0);
$header = ($isEmpty ? 'Закладки' : 'Закладки (' . Yii::t('app', '{n} артикул|{n} артикула|{n} артикулов', $dataProvider->totalItemCount) . ')');

$jsReplaceId = 'favorite-list-block';
$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
    var res = $(response);
    $('#{$jsReplaceId}').replaceWith(res.find('#{$jsReplaceId}'));
    $('#{$jsReplaceId} .js-checkbox input').trigger('initCheckboxes');
    $('body').trigger('yiiListViewUpdated')
"));

?>

<div class="bookmarks-page">

  <div class="wrapper">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <div class="bookmarks-page--caption">
    <h1 class="h1"><?php echo Yii::app()->meta->setHeader($header)?></h1>
  </div>

  <?php
  /**
   * Список товаров
   */
  ?>
  <div class="bookmarks-page--content" id="<?php echo $jsReplaceId ?>">
    <div class="wrapper">
      <?php if( $dataProvider->totalItemCount > 0 ) {?>
        <div class="bookmarks-page--controls">
          <a class="bookmarkd-page--form-link js-scroll-to" data-offset="-10" href="#bookmarks-form-section">Отправить менеджеру</a>
          <?php echo $this->favorite->ui->buttonRemoveAll('<i class="icon"></i>Удалить все закладки', ['class' => 'bookmarks-page--clear-button']) ?>
        </div>
        <?php $this->widget('FListView', [
          'id' => 'favorite-list',
          'itemsCssClass' => 'bookmarks-vitrine',
          'dataProvider' => $dataProvider,
          'sorterTemplate' => '_sorting',
          'itemView' => '/favorite/_product_block',
        ]);?>
        <?php } else { ?>
        <div class="text-center m35">
          Вы пока не добавляли товаров в закладки
        </div>
      <?php } ?>

    </div>
  </div>

  <?php
  /**
   * Форма
   */
  ?>
  <?php if( $dataProvider->totalItemCount > 0 ) {?>
  <div id="bookmarks-form-section">
    <div class="bookmarks-page--caption">
      <div class="h1">Запрос менеджеру</div>
    </div>

    <div class="wrapper">
      <div class="bookmarks-page--form-container">
        <?php echo $this->favoritesOrderForm ?>

        <div class="bookmarks-page--form-description">
          Наши менеджеры оперативно сообщат о&nbsp;наличии, условия, сроки доставки в Ваш город и индивидуальное предложение, в зависимости от суммы заказа.
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
</div>