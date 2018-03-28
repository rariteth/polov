<?php
/**
 * @var FavoriteController$this
 * @var FActiveDataProvider $dataProvider
 */
?>

<?php
$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'remove') {
    $('#list-block').replaceWith($(response).find('#list-block'));
    $('body').trigger('yiiListViewUpdated');
  }
"));?>
<div class="catalogue-page">

  <div class="catalogue-page--group">
    <div class="catalogue-page--pre js-catalogue-pre">
      <div class="container">
        <?php $this->renderPartial('/_breadcrumbs');?>
        <div class="catalogue-page--caption-line">
          <h1 class="catalogue-page--caption"><?php echo Yii::app()->meta->setHeader('Избранное')?></h1>
        </div>
      </div>
    </div>
  </div>

  <div id="list-block">
    <?php if( $dataProvider->totalItemCount > 0 ) {?>
      <?php $this->widget('FListView', [
        'id' => 'favorite-list',
        'itemsCssClass' => 'vitrine  tile-view',
        'dataProvider' => $dataProvider,
        //'template' => $this->renderPartial('_list_template', $_data_, true),
        'sorterTemplate' => '_sorting',
        'itemView' => '/favorite/_product_block',
        'skin' => ['showRemoveFavorite' => 1],
        'pager' => [
          'class' => 'FLinkPager',
          'maxButtonCount' => 5,
        ]]);
      ?>
    <?php } else {?>
      <div class="m35">
        В избранном нет товаров
      </div>
    <?php }?>
  </div>

  <div class="catalogue-menu-spoiler js-catalogue-menu-spoiler not-mobile">
    <?php $this->renderPartial('/_catalogue_menu', $_data_)?>
    <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
  </div>
</div>