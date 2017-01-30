<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
$text = $this->assignmentContent->getAssignmentText('sizes',$model->section, $model->type, $model->collection);
?>

<?php if($text) { ?>
  <!--noindex-->
  <div class="group product-card--centered-group">
    <div class="product-card--sizes-label light m5">Выберите <a href="#size-table" class="js-overlay js-size-table-link s14">размер<?php ViewHelper::echoIfNotEmpty($model->isBike(), ' рамы') ?></a>:</div>
    <div id="size-table" class="popup">
      <span class="popup--close js-popup-close"></span>
      <?php if( $model->isBike() ) $this->renderPartial('one/price_block/_popup_size_table_for_bikes', $_data_)?>
      <div class="h2 m15">Таблица размеров<?php ViewHelper::echoIfNotEmpty(isset($model->type), ' для раздела '.$model->type->name)?></div>
      <div><?php echo $text ?></div>
    </div>
  </div>
  <!--/noindex-->
<?php } ?>