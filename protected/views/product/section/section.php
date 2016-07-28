<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var FActiveDataProvider $actionDataProvider
 * @var Tag[] $tags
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

<div class="wrapper categories-list half-m not-mobile">
  <?php foreach($typeMenu as $item) {?>
    <a href="<?php echo $item['normalizedUrl']?>"><?php echo $item['label']?></a>
  <?php }?>
</div>

<div class="wrapper categories-list normal-m gray-select only-mobile">
  <select class="js-category-selector h36btn">
    <?php foreach($typeMenu as $item) {?>
      <option value="<?php echo $item['normalizedUrl']?>"><?php echo $item['label']?></option>
    <?php }?>
  </select>
</div>

<div class="wrapper half-m">
  <div class="selection-group">
    <?php if( !empty($banners) ) { ?>
      <div class="link-image js-slideshow">
        <?php foreach($banners as $i => $banner) { ?>
          <?php echo $banner->render();?>
        <?php } ?>
      </div>
    <?php } ?>

    <div class="selection">
      <div class="selection--caption">Подбор велосипеда</div>
      <a href="" class="selection--clear">Очистить</a>

      <div class="group">
        <div class="selection--filters-container">
          <div class="selection--filter">
            <div class="selection--label">Тип</div>
            <div class="selection--input">
              <select>
                <option>Двухподвес</option>
                <option>Хардтейл</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="selection--label">Пол</div>
            <div class="selection--input">
              <select>
                <option>Мужские</option>
                <option>Женские</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="selection--label">Рост</div>
            <div class="selection--input">
              <select>
                <option>196 см</option>
                <option>185 см</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="selection--label">Бренд</div>
            <div class="selection--input">
              <select>
                <option>CUBE</option>
                <option>Kona</option>
              </select>
            </div>
          </div>
          <div class="selection--filter">
            <div class="slider-inputs group double-m">
              <div class="fl">
                <span class="slider-inp-label">Цена от</span>
                <input id="filter-price-min" class="inp slider-inp" type="text" value="0" />
              </div>
              <div class="fr">
                <span class="slider-inp-label">до</span>
                <input id="filter-price-max" class="inp slider-inp" type="text" value="837000" />
                <span class="slider-inp-label">руб.</span>
              </div>
            </div>
            <div class="relative">
              <div id="filter-price-slider"></div>
              <input id="_bikes_catalog_gornye__price" type="hidden" name="_bikes_catalog_gornye_[price]" />
              <div class="slider-range group">
                <div class="fl">0</div>
                <div class="fr">837000</div>
              </div>
              <div class="slider-tooltip" id="filter-price-tooltip">
                Выбрано товаров:
                <span id="filter-price-tooltip-counter"></span>
                <a href="#" id="filter-price-tooltip-button">Показать</a>
              </div>
            </div>
            <script>
              var initFilter_price = function(){
                var key = 'price';
                $('#filter-price-slider').filterSlider({
                  'ranges' :  [0,837000,0,837000,100],
                  'controls' : {
                    hiddenInput    : '#filter-'+key+'-input',
                    minInput       : '#filter-'+key+'-min',
                    maxInput       : '#filter-'+key+'-max',
                    tooltip        : '#filter-'+key+'-tooltip',
                    tooltipButton  : '#filter-'+key+'-tooltip-button',
                    tooltipCounter : '#filter-'+key+'-tooltip-counter',
                    filterButton   : '#filter-submit'
                  }
                });
              };
              document.addEventListener('DOMContentLoaded', function() {
                $DOCUMENT.on('ready yiiListViewUpdated', function() {
                  initFilter_price();
                });
              });
            </script>
          </div>
        </div>

        <div class="selection-checkboxes">
          <div class="checkbox-item">
            <label class="checkbox">
              <input type="checkbox" />
              Со скидкой
            </label>
          </div>
          <div class="checkbox-item">
            <label class="checkbox">
              <input type="checkbox" />
              С подарком
            </label>
          </div>
        </div>

        <div class="text-center">
          <a href="" class="btn black-btn h33btn p12btn s14">Подобрать</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php //$this->renderPartial('section/_filters_horizontal', array('filter' => $this->getFilter()))?>

<div class="black-body normal-m">
  <div class="wrapper">
    <div class="bike-categories-list">

      <?php foreach($typeMenu as $item) {?>
        <div class="category">
          <div class="group">
            <a href="<?php echo $item['normalizedUrl'];?>" class="category--icon"><img src="<?php echo $item['icon'];?>" alt="" /></a>
            <div class="category--caption-block">
              <div class="inner">
                <div class="category--caption"><a href="<?php echo $item['normalizedUrl'];?>"><?php echo $item['label'];?></a></div>
                <div class="category--counter"><?php echo PriceHelper::price($item['productsAmount']);?> <?php echo Utils::plural($item['productsAmount'], 'модель, модели,моделей');?></div>
              </div>
            </div>
          </div>
          <div class="category--image">
            <a href="<?php echo $item['normalizedUrl'];?>"><img src="<?php echo $item['img'];?>" alt="" /></a>
          </div>
          <a href="#" class="category--details-link js-ajax-load-type" data-ajax-url="<?php echo $item['ajaxUrl'];?>"></a>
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
  <div class="wrapper level-1-paddings normal-m mobile-m0 mobile-toggler js-mobile-toggler">
    <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

    <div class="brands-carousel mobile-toggler--body">
      <ul class="js-brands-carousel">
        <?php foreach($categories as $category) { ?>
          <?php if( !empty($category->image) ) { ?>
            <li><a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>"><img src="<?php echo $category->image?>" alt="" /></a></li>
          <?php } ?>
        <?php } ?>
      </ul>
    </div>
  </div>
<?php } ?>

<?php if( !empty($tags) ) {?>
<div class="wrapper normal-m mobile-m0 mobile-toggler js-mobile-toggler">
  <div class="h3 bb normal-m mobile-m0 mobile-toggler--caption">Часто спрашиваемые</div>

  <div class="mobile-toggler--body">
    <div class="category-details--links">
      <?php foreach($tags as $tag) {?>
        <a href="<?php echo $this->createUrl('product/tag', array('id' => $tag->id));?>"><?php echo $tag->name;?></a>
      <?php }?>
    </div>
  </div>
</div>
<?php }?>

<?php if( $actionDataProvider->totalItemCount > 0 ) {?>

  <div class="light-gray-body">
    <div class="wrapper">
      <div class="h3 bb" style="padding-top: .75rem"><?php echo $model->name;?> со скидкой</div>
    </div>
    <div class="wrapper level-1-paddings">
      <?php $this->widget('FListView', array(
        'id' => 'product_list',
        'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
        'columnsCount' => 5,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => $actionDataProvider,
        'itemView' => '_product_block',
      ));
      ?>
    </div>
  </div>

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