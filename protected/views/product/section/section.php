<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var Showcase $showcase
 * @var Tag[] $catalogTags
 * @var array $_data_
 * @var array $typeMenu
 * @var Banner[] $banners
 * @var Product[] $services
 * @var ProductSection $model
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<?php $this->renderPartial('section/_top_block', $_data_);?>

<div class="blue-pattern-body">
  <div class="wrapper">
    <div class="bike-categories-list">

      <?php foreach($typeMenu as $item) {?>
        <div class="category">
          <div class="group">
            <?php if ( $item['icon'] != '/i/sp.gif' ) { ?>
              <a href="<?php echo $item['normalizedUrl'];?>" class="category--icon frames-<?php echo $item['type_frame'];?>"><img src="<?php echo $item['icon'];?>" alt="" /></a>
            <?php } ?>
            <div class="category--caption-block">
              <div class="inner">
                <div class="category--caption"><a href="<?php echo $item['normalizedUrl'];?>"><?php echo $item['label'];?></a></div>
                <div class="category--counter"><?php echo PriceHelper::price($item['productsAmount']);?> <?php ViewHelper::showProductTypeBySection($model, $item['productsAmount']);?></div>
              </div>
            </div>
          </div>
          <div class="category--image">
            <a href="<?php echo $item['normalizedUrl'];?>"><img src="<?php echo $item['img'];?>" alt="" /></a>
          </div>

          <?php if( !empty($item['items']) ) {?>
            <a href="#" class="category--details-link js-ajax-load-type" data-ajax-url="<?php echo $item['ajaxUrl'];?>"></a>
          <?php }?>
        </div>
      <?php }?>

      <div class="category-dummy"></div>
      <div class="category-dummy"></div>
      <div class="category-dummy"></div>
      <div class="category-dummy"></div>
    </div>
  </div>
</div>

<div class="category-details popup js-type-popup">
  <span class="popup--close js-popup-close"></span>
  <div class="js-type-popup-content"></div>
</div>

<script language="JavaScript">
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      $('.js-ajax-load-type').on('click', function(e){
        e.preventDefault();
        $.mouseLoader(true);
        $.post($(this).data('ajax-url'), 'html', function(data) {
          console.log(data);
          var content = $('<div class="js-type-popup-content">' + data + '</div>');
          $('.js-type-popup-content').replaceWith(content);
          $.overlayLoader(true, $('.js-type-popup'));
          $.mouseLoader(false);
        });
      });
    });
  });
</script>

<?php if( !empty($categories) ) { ?>
  <div class="wrapper level-1-paddings mobile-m0 mobile-toggler js-mobile-toggler top-normal-m normal-p">
    <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

    <div class="brands-carousel mobile-toggler--body">
      <ul class="js-brands-carousel">
        <?php foreach($categories as $category) { ?>
          <?php if( !empty($category->image) ) { ?>
            <li><a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>"><img src="<?php echo $category->image?>" alt="" /></a></li>
          <?php } ?>
        <?php } ?>
      </ul>
      <div class="carousel-prev"></div>
      <div class="carousel-next"></div>
    </div>
  </div>
<?php } ?>

<?php if( !empty($catalogTags) ) {?>
  <div class="wrapper mobile-m0 mobile-toggler js-mobile-toggler top-normal-m normal-p">
    <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Часто спрашиваемые</div>

    <div class="mobile-toggler--body">
      <div class="category-details--links">
        <?php foreach($catalogTags as $tag) {?>
          <a href="<?php echo $this->createUrl('product/tag', array('id' => $tag->id));?>"><?php echo $tag->name;?></a>
        <?php }?>
      </div>
    </div>
  </div>
<?php }?>

<?php if( $showcase->count() ) { ?>
  <?php foreach($showcase as $tab) { ?>
  <div class="light-gray-body">
    <div class="wrapper">
      <div class="h3 bb" style="padding-top: .75rem"><?php echo $tab->name?></div>
    </div>
    <div class="wrapper level-1-paddings">
      <?php $this->widget('FListView', array(
        'id' => 'product_list',
        'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
        'columnsCount' => 5,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => $tab->getDataProvider(),
        'itemView' => '_product_block',
      ));
      ?>

      <?php if( !empty($tab->getAltName()) ) { ?>
        <div class="text-center">
          <a class="btn blue-btn h33btn p15btn s16 center m15" href="<?php echo $this->createUrl('product/vitrine', array('vitrine' => $tab->getGroupId()))?>"><?php echo $tab->getAltName()?></a>
        </div>
      <?php } ?>

    </div>
  </div>
  <?php } ?>
<?php }?>

<?php if( !empty($services) ) {?>
  <div class="services-section">
    <div class="wrapper">
      <div class="h3 bb">Услуги</div>
    </div>
    <div class="wrapper level-1-paddings">
      <div class="vitrine js-vitrine-swiper">
        <?php foreach($services as $service) {?>
          <div class="product">
            <div class="product--icons"></div>
            <a href="<?php echo $service->getUrl();?>" class="product--image">
              <img class="animate-image js-lazy-load-img" src="/f/product/pre_khranenie_kartochka.jpg" data-src="<?php echo $service->getImage()->pre;?>" alt="<?php echo CHtml::encode($service->name);?>">
              <noscript><img src="<?php echo $service->getImage()->pre;?>" alt="<?php echo CHtml::encode($service->name);?>" /></noscript>
            </a>
            <div class="product--name">
              <a href="<?php echo $service->getUrl();?>"><?php echo $service->name;?></a>
            </div>
            <?php if( !empty($service->articul) ) {?>
              <div class="product--article">арт. <?php echo $service->articul;?></div>
            <?php }?>
            <div class="product--price-block half-m">
              <div class="price"><?php echo PriceHelper::price($service->getPrice(), ' <span class="currency">руб.</span>');?></div>
            </div>
            <div class="text-center">
              <a  class="btn green-btn h33btn w142btn s20" href="<?php echo $service->getUrl();?>">Подробнее</a>
            </div>
          </div>
        <?php }?>

        <div class="product product-dummy"></div>
        <div class="product product-dummy"></div>
        <div class="product product-dummy"></div>
        <div class="product product-dummy"></div>
      </div>
    </div>
  </div>
<?php }?>