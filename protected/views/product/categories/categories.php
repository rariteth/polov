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
</div>

<div class="wrapper">
  <div class="group level-1-paddings">
    <?php /*
    <div class="l-main">
      <h1 class="h1 extended-m">Популярные бренды</h1>

      <div class="main-brands m30">
        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/cube.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/scott.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/kross.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/romet.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/totem.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/cronus.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/merida.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/gt.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/smart.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/mizumi.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/forward.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/ghost.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/stels.png" alt="" /></a>
        </div>

        <div class="brand">
          <a href="" class="brand--logo"><img src="/f/brands/stinger.png" alt="" /></a>
        </div>
      </div>
    </div>
    <div class="r-main">
    */?>
    <div class="main">
      <div class="h1 normal-m">Все бренды</div>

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
</div>