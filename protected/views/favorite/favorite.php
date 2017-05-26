<?php
/**
 * @var FavoriteController$this
 * @var FActiveDataProvider $dataProvider
 */
?>
<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs'); ?>
  <?php ViewHelper::header('Избранное', 'h1', ['class' => 'favorite--caption h1 light m20'])?>
  <?php /*
  <div class="catalogue-sorting">
    <div class="catalogue-sorting--item">
      <div class="sort-label">Сортировка</div>
      <select>
        <option>Не важно</option>
        <option>Важно</option>
      </select>
    </div>

    <div class="catalogue-sorting--item">
      <div class="sort-label">По объему</div>
      <select>
        <option>0,5 л</option>
        <option>1 л</option>
      </select>
    </div>

    <div class="catalogue-sorting--item">
      <div class="sort-label">По цене</div>
      <select>
        <option>500 руб.</option>
        <option>1 000 руб.</option>
      </select>
    </div>

    <div class="catalogue-sorting--item">
      <label class="checkbox js-checkbox">Показать только товары в наличии <input type="checkbox" /></label>
    </div>

    <div class="catalogue-sorting--item">
      <div class="sort-label">Отображение</div>
      <a data-list-id="product_list" id="tablet" class="catalogue-view-icon tile-view is-active" href="#"></a>
      <a data-list-id="product_list" id="line" class="catalogue-view-icon line-view" href="#"></a>
    </div>
  </div>
 */ ?>
</div>
<?php
$this->favorite->ui->addAfterAjaxScript(new CJavaScriptExpression("
  if (action == 'remove') {
    $('#list-block').replaceWith($(response).find('#list-block'));
    $('body').trigger('yiiListViewUpdated');
  }
"));?>

<div class="search-results-wrapper no-overflow">
  <div class="wrapper wide" id="list-block">
    <?php if( $dataProvider->totalItemCount > 0 ) {?>
      <?php $this->widget('FListView', [
        'id' => 'favorite-list',
        'itemsCssClass' => 'vitrine tile-view',
        'dataProvider' => $dataProvider,
        'template' => '{items}<div class="catalogue-sorting bottom-sorting">{pager}</div>',
        'itemView' => '/product/_product_block',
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
</div>

