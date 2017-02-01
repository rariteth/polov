<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @var Product $model
 */
?>

<div itemscope itemtype="http://schema.org/Product" style="display: none;">
  <meta itemprop="name" content="<?php echo CHtml::encode($model->getName()) ?>">

  <?php if($image = $model->getImage()) { ?>
  <meta itemprop="image" content="<?php echo CHtml::encode(trim(Yii::app()->homeUrl, '/') . '/' . ltrim($image->big, '/'))  ?>">
  <?php } ?>

  <meta itemprop="description" content="<?php echo CHtml::encode($model->content) ?>" >

  <div itemprop="offers" itemscope itemtype="http://schema.org/Offer">
    <meta itemprop="price" content="<?php echo CHtml::encode($model->getPrice()) ?>">
    <meta itemprop="priceCurrency" content="RUB">

    <?php if($model->isAvailable()){ ?>
    <link itemprop="availability" href="http://schema.org/InStock">
    <?php } ?>
  </div>
</div>