<?php
/**
 * @var ProductController $this
 * @var Banner[] $banners
 * @var ProductPartition $partition
 * @var FActiveDataProvider $dataProvider
 */
?>
<?php if( $banners ) {?>
  <div class="actions-rotator js-slideshow">
    <?php foreach($banners as $banner) {?>
      <div class="item" <?php echo $banner->image ? 'style="background-url(\"'.$banner->image.'\");"' : ''?>>
        <div class="wrapper">
          <?php echo $banner->code;?>
        </div>
      </div>
    <?php }?>
  </div>
<?php }?>

<div class="row row_equal-heights goods-sections">
  <div class="goods-sections--caption">
    <div class="subcaption">
      <?php echo $partition->name;?>
    </div>
  </div>
  <?php foreach($partition->getSections() as $key => $section) {?>
    <a class="item<?php echo $key%2 ? ' item_bottom-caption' : ' item_top-caption';?>" href="<?php echo $section->getUrl();?>" style="background-image: url('<?php echo $section->image?>')">
      <div class="item--caption"><?php echo $section->name?><i class="arrow-icon"></i></div>
    </a>
  <?php }?>
</div>

  <?php
    $this->widget('FListView', [
      'id' => 'product_list',
      'template' => $this->renderPartial('/product/_partition_list_template', $_data_, true),
      'htmlOptions' => ['class' => 'vitrine'],
      'containerTag' => null,
      'itemsTagName' => null,
      'emptyText' => '',
      'dataProvider' => $dataProvider,
      'itemView' => '/product/_product_block',
    ]);
  ?>

<div class="brands-section">
  <div class="wrapper">
    <div class="brands-section--caption">Бренды</div>
    <div class="brands-list">
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-2.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-3.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-4.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-5.png" alt="" />
      </a>
    </div>
  </div>
</div>

<?php if( !empty($partition->content) ) {?>
  <div class="wrapper page-bottom-text">
    <div class="text-container">
      <?php echo $partition->content?>
    </div>
  </div>
<?php }?>

<div class="catalogue-menu-spoiler js-catalogue-menu-spoiler">
  <?php $this->renderPartial('/_catalogue_menu', $_data_)?>

  <button class="bottom-catalogue-link js-toggle-catalogue-menu">Каталог товаров</button>
</div>
