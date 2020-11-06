<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $colors
 * @var array $companions
 */
?>

<div class="product-card__gallery">
  <?php $gallery = $model->getImages('gallery') ?>
  <?php if (!empty($gallery)) { ?>
    <div class="product-card__thumbs js-gallery-thumbs">
      <?php if ($image = $model->getImage()) { ?>
        <div class="item">
          <img src="<?php echo $image->pre?>" alt="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>" title="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>" />
        </div>
      <?php } ?>
      <?php foreach ($gallery as $image) { ?>
        <div class="item">
          <img src="<?php echo $image->pre?>" alt="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>" title="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>">
        </div>
      <?php } ?>
    </div>
  <?php } ?>
  <?php if ($image = $model->getImage()) { ?>
    <div class="product-card__main-image-container">
      <div class="product-card__main-image js-gallery-slider">
        <a href="<?php echo $image?>" data-fancybox="product-gallery">
          <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="animate-image" />
        </a>
        <?php if (!empty($gallery)) { ?>
          <?php foreach ($gallery as $image) { ?>
            <a href="<?php echo $image?>" data-fancybox="product-gallery">
              <img src="<?php echo $image->big?>" alt="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>" title="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>">
            </a>
          <?php } ?>
        <?php } ?>
      </div>
      <div class="product-card__icons action-icons">
        <?php $this->renderPartial('components/icons', ['data' => $model, 'index' => 0]);?>
      </div>
    </div>
  <?php } ?>
</div>
