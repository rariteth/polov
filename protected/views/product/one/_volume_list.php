<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $colorsDataProvider
 * @var array $_data_
 * @var Product $model
 */
?>
<?php if( $volumeList = $model->getRelatedProductManager()->getVolumes() ) { ?>
  <div class="product-card--choice-block js-choice-block js-mobile-spoiler">
    <div class="product-choice-block--label js-mobile-spoiler-anchor">Объем</div>
    <div class="product--choice-param js-mobile-spoiler-body">
      <?php foreach($volumeList as $item) {?>
        <a href="<?php echo $item['url'];?>">
          <label class="item js-radio<?php echo $item['id'] == $model->id ? " is-checked" : ""?>">
            <div class="inner">
              <?php echo $item['label'];?>
              <span><?php echo PriceHelper::price($item['price'], ' руб.')?></span>
              <?php /*<input type="radio" name="product-<?php echo $model->id?>-volume"/>*/?>
            </div>
          </label>
        </a>
      <?php }?>
      <?php /*
      <label class="item js-radio">
        <div class="inner">
          500 мл
          <span>15 000 руб.</span>
          <input type="radio" name="product-<?php echo $model->id?>-volume" />
        </div>
      </label>
      <label class="item js-radio">
        <div class="inner">
          750 мл
          <span>1 530 000 руб.</span>
          <input type="radio" checked name="product-<?php echo $model->id?>-volume" />
        </div>
      </label>
      <label class="item js-radio">
        <div class="inner">
          15 000 мл
          <span>5 000 руб.</span>
          <input type="radio" name="product-<?php echo $model->id?>-volume" />
        </div>
      </label>
      <span class="product-choice-block--toggle js-toggle-choice-block">Все объемы</span>
      */?>
    </div>
  </div>
<?php }?>