<?php
/**
 * @var Product $data
 * @var $this FController
 * @var $collection FCollection
 */
?>
<li class="product">
  <?php if( $collection = Arr::get($widget->skin, 'collection') ) {?>
    <?php echo $collection->buttonRemove($data, '', array('class' => 'products-panel--remove'))?>
  <?php }?>

  <?php /*
   <div class="product--icons">
    <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
      <div class="discount">
        <div class="discount-percent"><?php echo $economy?>%</div>
        <div class="economy">экономия<br /><?php echo PriceHelper::price($data->getPriceOld() - $data->getPrice(), ' руб.')?></div>
      </div>
    <?php } ?>

    <?php if( $data->novelty ) { ?>
      <span class="simple-icon new">new</span>
    <?php } ?>
    <?php if( $data->spec ) { ?>
      <span class="simple-icon leader">хит</span>
    <?php } ?>
    <?php if( $economy = PriceHelper::getEconomyPercent($data->getPriceOld(), $data->getPrice()) ) { ?>
      <span class="simple-icon sale">sale</span>
    <?php } ?>
  </div>
 */?>

  <a href="<?php echo $data->getUrl()?>" class="product--image">
    <?php if( $image = $data->getImage() ) { ?>
      <img src="<?php echo $image->pre?>" alt="<?php echo $data->getHeader()?>" />
    <?php } ?>
  </a>

  <div class="product--name">
    <a href="<?php echo $data->getUrl()?>"><?php echo $data->getHeader()?></a>
  </div>

  <div class="product--article">
    <?php if( $article = $data->articul ) { ?>
      <?php echo "арт. ".$article; ?>
    <?php } ?>
  </div>

  <div class="product--price-block half-m">
    <?php if( PriceHelper::isNotEmpty($data->getPriceOld()) ) { ?>
      <div class="old-price">
        <?php echo PriceHelper::price($data->getPriceOld(), ' <span class="currency">руб.</span>')?>
      </div>
    <?php } ?>
    <div class="price">
      <?php echo PriceHelper::price($data->getPrice(), ' <span class="currency">руб.</span>')?>
    </div>
  </div>

  <?php /* ?>
  <div class="product--gift-link">
    <a href="">+ подарок на 2 000 руб.</a>
  </div>
  <?php */ ?>

<?php /*
  <div class="product--credit-link">
    <a href="">Кредит от 100 000 руб.</a>
  </div>
 */?>

  <?php // echo $this->compare->buttonAdd($data, null, array('class' => 'product--compare-link'))?>
</li>