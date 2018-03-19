<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var HeaderManager $headerManager
 * @var $bottom_banner Banner
 */
?>
  <div class="catalogue-page">

    <?php $this->widget('FListView', [
      'id' => 'product_list',
      'itemsCssClass' => 'vitrine '.($this->isTable() ? ' tile-view' : ' line-view'),
      'dataProvider' => $dataProvider,
      'template' => $this->renderPartial('_list_template', $_data_, true),
      'sorterTemplate' => '_sorting',
      'itemView' => $this->getViewTemplate(),
      'ajaxUpdate' => true,
      'enableHistory' => true,
      'ajaxType' => 'POST',
      'pager' => [
        'class' => 'IASPager',
        'maxButtonCount' => 5,
        'renderFirstAndLast' => true,
      ]
    ]);
    ?>

    <div class="catalogue-menu-spoiler js-catalogue-menu-spoiler not-mobile">
      <?php $this->renderPartial('/_catalogue_menu', $_data_)?>

      <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
    </div>
  </div>
