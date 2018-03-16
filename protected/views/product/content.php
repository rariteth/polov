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
      'ajaxUpdate' => 'left-filter',
      'enableHistory' => true,
      'ajaxType' => 'POST',
      'pager' => [
        'class' => 'IASPager',
        'maxButtonCount' => 5,
        'renderFirstAndLast' => true,
      ]
    ]);
    ?>

    <div class="catalogue-menu-spoiler js-catalogue-menu-spoiler">
      <?php $this->renderPartial('/_catalogue_menu', $_data_)?>

      <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
    </div>
  </div>
<?php /*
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
          <!--noindex-->
          <?php $this->renderPartial('filter/_filters', $_data_);?>
          <!--/noindex-->
        </div>

        <?php if( $content = $this->getAssignmentContent('catalogLeft', [$this->getCurrentSection()]) ) {?>
          <!--noindex-->
          <?php echo $content;?>
          <!--/noindex-->
        <?php }?>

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

        <div class="catalogue--caption"><?php ViewHelper::header($headerManager->createHeader(), 'h1', ['class' => 'h1 light'])?><?php echo '<span class="caption--counter">('.$dataProvider->totalItemCount.')</span>'?></div>

        <div class="mobile-filters-link only-small-handheld">
          <a href="#left" class="js-overlay">Фильтры</a>
        </div>

        <?php $this->widget('FListView', [
          'listName' => $model instanceof ProductSection ? $model->name : '',
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine catalogue'.($this->isTable() ? ' tile-view' : ' line-view'),
          'dataProvider' => $dataProvider,
          'template' => $this->renderPartial('_list_template', $_data_, true),
          'sorterTemplate' => '_sorting',
          'itemView' => $this->getViewTemplate(),
          'ajaxUpdate' => 'left-filter',
          'ajaxUrl' => Yii::app()->request->getCurrentFilterUrl(),
          'enableHistory' => true,
          'ajaxType' => 'POST',
          'afterAjaxUpdate' => 'function(id, data){
            $.fn.yiiListView.afterAjaxHandler(id, data);
            if ($(".pager .next").length && !$(".pager .next").hasClass("hidden")) {
              $(".catalogue").append($("<a href=\'" + $(".pager .next a").attr("href") + "\' class=\'next-page-placeholder\'><span>Следующая страница</span></a>").on("click", function(e) {
                e.preventDefault();
                $(".bottom-sorting .pager .next a").click();
              }));
              var size = $(".catalogue .product").length;
              if ( size == 30 ) {
                $(".next-page-placeholder").addClass("thirty");
              } else if ( size == 60 ) {
                $(".next-page-placeholder").addClass("sixty");
              }
            }
            $(".js-lazy-pic").unveil(200); }',
          'pager' => [
            'class' => 'IASPager',
            'maxButtonCount' => 5,
            'header' => '<div class="sort-label">Страницы</div>',
            'renderFirstAndLast' => true,
          ]
        ]);
        ?>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            if ( $('.pager .next').length && !$('.pager .next').hasClass('hidden') ) {
              $('.catalogue').append( $('<a href="' + $('.pager .next a').attr('href') + '" class="next-page-placeholder"><span>Следующая страница</span></a>').on('click', function(e) {
                e.preventDefault();
                $('.bottom-sorting .pager .next a').click();
              }));
              var size = $('.catalogue .product').length;
              if ( size == 30 ) {
                $('.next-page-placeholder').addClass('thirty');
              } else if ( size == 60 ) {
                $('.next-page-placeholder').addClass('sixty');
              }
            }
          });
        </script>

        <?php if($bottom_banner !== false) { ?>
          <div class="catalogue-teaser js-catalogue-teaser">
            <a href="<?php echo $bottom_banner->url ?>">
              <?php if($bannerImage = $bottom_banner->image) { ?>
              <img src="<?php echo $bannerImage ?>" alt="" class="not-mobile" />
              <?php } ?>
              <?php if($bannerImage = $bottom_banner->mobileImage) { ?>
              <img src="<?php echo $bannerImage ?>" alt="" class="only-mobile" />
              <?php } ?>
              <span class="catalogue-teaser--close js-close"></span>
            </a>
          </div>
          <?php unset($bannerImage); ?>
        <?php } ?>

      </section>
    </div>
  </div>
</div>

<?php echo $this->textBlock('catalog_footer_text')?>
 */?>