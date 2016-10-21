<?php
/**
 * @var ProductController $this
 * @var ProductPartition $model
 * @var ProductCategory[] $categories
 * @var ProductCategory[] $popularCategories
 *
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper">
  <div class="group level-1-paddings">

    <?php if( !empty($popularCategories) ) {?>
      <div class="m50">
        <h1 class="h1 bb extended-m">Популярные бренды</h1>

        <div class="group">
          <div class="main-brands m30">
            <?php foreach($popularCategories as $category) {?>
              <div class="brand">
                <a href="<?php echo $this->createUrl('product/category', ['partition' => $model->url, 'category' => $category->url]);?>" class="brand--logo"><img src="<?php echo $category->image;?>" alt="" /></a>
              </div>
            <?php }?>
          </div>
        </div>
      </div>
    <?php }?>
    <div class="group">
      <div class="h2 bb normal-m">Все бренды</div>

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