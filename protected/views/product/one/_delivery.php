<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $colors
 * @var array $companions
 */
?>

<div class="text-container small-text">
  <?php $deliveryText = !empty($model->section) && !empty($model->section->delivery) ? $model->section->delivery : $this->textTemplateRegister('card-delivery', '//default/product/card/delivery', [])?>
  <?php echo $deliveryText;?>
</div>