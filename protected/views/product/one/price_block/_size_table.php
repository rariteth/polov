<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>
<?php if( ViewHelper::allowedShowTableSize($model) ) {?>
  <div class="group product-card--centered-group">
    <div class="product-card--sizes-label light m5">Выберите <a href="#size-table" class="js-overlay js-size-table-link s14">размер<?php ViewHelper::echoIfNotEmpty($model->isBike(), ' рамы') ?></a>:</div>
    <div id="size-table" class="popup">
      <span class="popup--close js-popup-close"></span>
      <div class="h2 m15">Таблица размеров</div>
      <div><?php echo $this->textBlock('size_table');?></div>
    </div>
  </div>
<?php }?>