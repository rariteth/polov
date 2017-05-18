<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var FArrayDataProvider $dataProvider
 * @var HeaderManager $headerManager
 */
?>

<div class="wrapper wide">
  <?php $this->renderPartial('/_breadcrumbs');?>
</div>

<div class="no-overflow">
  <div class="wrapper wide">
    <div class="group">
      <aside id="left" class="left-aside js-scrollable-aside">
        <div class="mobile-filters-close js-close-popup only-small-handheld"></div>

        <div class="filters-border">

          <?php // $this->renderPartial('_menu', $_data_)?>
          <?php $this->renderPartial('filter/_filters', $_data_);?>

        </div>

        <div class="somelier not-small-handheld">
          <div class="somelier--image">
            <img src="/f/images/somelier.jpg" alt="" />
            <?php /*
            <div class="somelier--name">
              Татьяна Гуназова
              <div>сомелье</div>
            </div>
            */ ?>
          </div>
          <div class="somelier--text">
            Знакомьтесь, это наш специалист по<br>
            винам. Отлично разбирается в винах<br>
            и поможет Вам сделать покупку.
          </div>
          <div class="somelier--link"><a href="#" class="js-overlay">Звоните!</a></div>
          <div class="somelier--phone">8 (800) 684-80-80</div>
        </div>

        <?php $this->renderPartial('_wine_day', $_data_);?>

        <div class="not-small-handheld">
          <?php foreach(Banner::model()->getByCurrentUrlAll('catalog_left') as $banner) {?>
            <?php if( !empty($banner->code) ) {?>
              <?php echo $banner->code;?>
            <?php } else {?>
              <div class="m20">
                <?php echo $banner->render();?>
              </div>
            <?php }?>
          <?php }?>
        </div>

      </aside>

      <section id="main" class="main-section">

        <?php ViewHelper::header($headerManager->createHeader(), 'h1', ['class' => 'h1 light m10 catalogue--caption'])?>

        <div class="mobile-filters-link only-small-handheld">
          <a href="#left" class="js-overlay">Фильтры</a>
        </div>

        <?php $this->widget('FListView', array(
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine catalogue'.($this->isTable() ? ' tile-view' : ' line-view'),
          'dataProvider' => $dataProvider,
          'template' => $this->renderPartial('_list_template', $_data_, true),
          'sorterTemplate' => '_sorting',
          'itemView' => $this->getViewTemplate(),
          'ajaxUpdate' => 'left-filter',
          'ajaxVar' => null,
          'enableHistory' => true,
          'ajaxType' => 'POST',
          'pager' => array(
            'class' => 'IASPager',
            'maxButtonCount' => 5,
            'header' => '<div class="sort-label">Страницы</div>',
            'renderFirstAndLast' => true,
          )
        ));
        ?>

      </section>
    </div>
  </div>
</div>

<?php echo $this->textBlock('catalog_footer_text')?>