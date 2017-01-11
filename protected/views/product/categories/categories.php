<?php
/**
 * @var ProductController $this
 * @var ProductPartition $model
 * @var ProductCategory[] $categories
 * @var ProductCategory[] $popularCategories
 * @var array $_data_
 */
?>
<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper">
  <div class="group level-1-paddings">

    <?php $this->renderPartial('categories/_categories_menu', $_data_);?>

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

<script>
  alert('Буй')
</script>
