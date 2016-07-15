<?php
/**
 * @var ProductController $this
 * @var ProductPartition $model
 * @var ProductCategory[] $categories
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
  <!--<h1 class="h1 uppercase extended-m">Популярные бренды</h1>-->
</div>

<div class="wrapper">
  <div class="group level-1-paddings">
    <?php /* ?>
    <div class="main-brands m30">
      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/cube.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-1.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/scott.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-2.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/kross.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-3.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/romet.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-4.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/totem.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-5.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/cronus.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-6.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/merida.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-7.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/gt.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-8.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/smart.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-9.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/mizumi.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-10.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/forward.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-11.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/ghost.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-12.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/stels.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-13.jpg" alt="" /></a>
      </div>

      <div class="brand">
        <a href="" class="brand--logo"><img src="/f/brands/stinger.png" alt="" /></a>
        <a href="" class="brand--image"><img src="/f/brands/brand-image-14.jpg" alt="" /></a>
      </div>
    </div>
    <?php echo */ ?>

    <div class="h1 uppercase normal-m">Все бренды</div>

    <ul class="alphabet-list">
      <?php foreach($categories as $letter => $data) { ?>
      <li>
        <span class="alphabet-letter"><?php echo $letter?></span>
        <ul>
          <?php foreach($data as $category) { ?>
          <li>
            <a href="<?php echo $this->createUrl('product/category', array('partition' => $model->url, 'category' => $category->url))?>">
              <?php echo $category->name?>
            </a>
          </li>
          <?php } ?>
        </ul>
      </li>
      <?php } ?>
    </ul>
  </div>
</div>