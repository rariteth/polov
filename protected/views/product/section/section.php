<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var DataProviderList $dataProviderList
 * @var array $tags
 * @var Product[] $services
 * @var array $_data_
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>


<div class="wrapper categories-list normal-m">
  <?php foreach($types as $type) { ?>
    <a href="<?php echo $this->createUrl('product/type', array('type' => $type->url))?>"><?php echo $type->name?></a>
  <?php } ?>
</div>

<?php if( !empty($banners) ) { ?>
  <div class="not-mobile index-action-links normal-m">
    <div class="wrapper group">
      <?php foreach($banners as $i => $banner) { ?>
        <div class="half-width <?php echo $i % 2 ? 'fl' : 'fr'?>">
          <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt=""></a>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<?php $this->renderPartial('section/_filters_horizontal', array('filter' => $this->getFilter()))?>

<div class="light-gray-body mobile-white-body">
  <div class="wrapper">

    <?php foreach($types as $type) { ?>
      <?php if( $dataProvider = $dataProviderList->getDataProvider($type->id) ) { ?>

      <section class="bikes-category">
        <div class="bikes-category--header">
          <div class="caption-half">
            <?php if( $image = $type->image ) { ?>
            <div class="bikes-category--pic">
              <img src="<?php echo $type->image?>" alt="" />
            </div>
            <?php } ?>
            <div class="bikes-category--caption">
              <?php echo $type->name;?>
            </div>
            <div class="bikes-category--link">
              <?php echo CHtml::link('Все модели', array('product/type', 'type' => $type->url))?>
            </div>
          </div>

          <?php if( !empty($tags[$type->id]) ) { ?>
          <div class="tags-half">
            <div class="inner">
              Популярные запросы:
              <?php foreach($tags[$type->id] as $tag) { ?>
                <a href="<?php echo $this->createUrl('product/tag', array('id' => $tag['id']))?>"><?php echo $tag['name']?></a>
              <?php } ?>
              <?php /*?><a href="" class="more-tags js-more-tags">Еще...</a><?php */?>
            </div>
          </div>
          <?php } ?>
        </div>


        <?php $this->widget('FListView', array(
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
          'pagerCssClass' => 'pager fr',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>',
          'dataProvider' => $dataProvider,
          'itemView' => '_product_block',
          ));
        ?>
      </section>

      <?php } ?>
    <?php } ?>

  </div>
</div>



<div class="extended-m">
  <?php $this->renderPartial('/product/_services', $_data_)?>
</div>

<?php //$this->renderPartial('/_shop_features')?>

<?php //$this->renderPartial('/product/_seen')?>