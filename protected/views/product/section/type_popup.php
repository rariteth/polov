<?php
/**
 * @var ProductController $this
 * @var ProductType $model
 * @var int $productsAmount
 * @var array $collectionMenu
 * @var FActiveDataProvider $dataProvider
 */
?>
  <div class="category-details--top">
    <?php $url = $this->createUrl('product/type', array('partition' => $model->section->partition->url, 'type' => $model->url));?>
    <a href="<?php echo $url;?>" class="category--icon frames-<?php echo $model->icon_frame;?>"><img src="<?php echo $model->iconImage;?>" alt="" /></a>
    <div class="category--caption-block">
      <div class="inner">
        <div class="category--caption"><a href="<?php echo $url;?>"><?php echo $model->name;?></a></div>
        <div class="category--counter"><?php echo $productsAmount.' '.Utils::plural($productsAmount, 'модель,модели,моделей');?></div>
      </div>
    </div>
    <div class="category-details--description">
      <?php echo $model->notice;?>
    </div>
  </div>

  <?php if( $dataProvider->totalItemCount > 0 ) {?>
    <div class="category-details--bottom" style="background-image: url(/f/images/category-1-bg.jpg">
      <div class="inner">
        <div class="category-details--links">
          <div class="bb">Типы велосипедов</div>
          <?php foreach($collectionMenu as $item) {?>
            <div>
              <a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a>
            </div>
          <?php }?>
        </div>

        <?php // <div class="s18 light h3">Популярные модели</div> ?>
        <?php $this->widget('FListView', array(
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
          'dataProvider' => $dataProvider,
          'itemView' => '_product_block',
          'skin' => array('lazyLoaderDisabled' => true)
        ));
        ?>
      </div>
    </div>
  <?php }?>