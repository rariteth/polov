<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @var string $name
 * @var string $description
 * @var FActiveImage $image
 * @var string $price
 * @var bool $available
 */
?>

<div itemscope itemtype="http://schema.org/Product" style="display: none;">
  <meta itemprop="name" content="<?php echo CHtml::encode($name) ?>">

  <?php if($image) { ?>
  <meta itemprop="image" content="<?php echo CHtml::encode(trim(Yii::app()->homeUrl, '/') . '/' . ltrim($image->big, '/'))  ?>">
  <?php } ?>

  <?php if($description) {?>
  <meta itemprop="description" content="<?php echo CHtml::encode($description) ?>" >
  <?php } ?>

  <div itemprop="offers" itemscope itemtype="http://schema.org/Offer">
    <meta itemprop="price" content="<?php echo CHtml::encode($price) ?>">
    <meta itemprop="priceCurrency" content="RUB">

    <?php if($available){ ?>
    <link itemprop="availability" href="http://schema.org/InStock">
    <?php } ?>
  </div>
</div>