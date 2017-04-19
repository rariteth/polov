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

<?php if( $yearList = $model->getRelatedProductManager()->getYears() ) {?>
  <div class="product-card--choice-block js-choice-block js-mobile-spoiler">
    <div class="product-choice-block--label js-mobile-spoiler-anchor">Винтаж</div>
    <div class="product--choice-param js-mobile-spoiler-body">
      <?php foreach($yearList as $item) {?>
        <a href="<?php echo $item['url'];?>">
        <label class="item js-radio<?php echo $item['id'] == $model->id ? " is-checked" : ""?>">
            <div class="inner">
              <?php echo $item['label'];?>
              <span><?php echo PriceHelper::price($item['price'], ' руб.')?></span>
            </div>
          </label>
        </a>
      <?php }?>
      <?php /*
      <label class="item js-radio">
        <div class="inner">
          2006
          <span>15 000 руб.</span>
          <input type="radio" name="product-<?php echo $model->id?>-vintage" />
        </div>
      </label>
      <label class="item js-radio">
        <div class="inner">
          2010
          <span>25 000 руб.</span>
          <input type="radio" checked name="product-<?php echo $model->id?>-vintage" />
        </div>
      </label>
      <label class="item js-radio">
        <div class="inner">
          2011
          <span>35 000 руб.</span>
          <input type="radio" name="product-<?php echo $model->id?>-vintage" />
        </div>
      </label>
      <span class="product-choice-block--toggle js-toggle-choice-block">Все винтажи</span>
   */?>
    </div>
  </div>
<?php }?>