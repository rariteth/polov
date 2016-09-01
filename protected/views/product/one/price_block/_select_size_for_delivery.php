<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $product
 */
?>

<?php if( $model->isAvailable() && $model->isSetOffers(false) ) {?>

<div class="product-card--sizes js-size-toggler">
  <?php foreach($model->getOffers() as $offer) { ?>
    <?php if( empty($offer->getShortName()) ) continue;?>
    <?php echo ViewHelper::getOfferElement($offer, array('class' => 'size'), '<span class="bb">'.$offer->getShortNamePart(1).' <span class="nn s12">'.$offer->getShortNamePart(2, 'рост ').'</span></span>');?>
  <?php } ?>
</div>
<?php }?>

<script type="text/javascript">
  //<![CDATA[
  document.addEventListener('DOMContentLoaded', function() {
    $(function () {
      $('.js-size-toggler .size').on('click', function() {
        $('.product-card--buttons .to-basket').data($(this).data());

        // Собщить о поступлении
        if( $('#WaitIncoming_offer_id').length > 0 )
          $('#WaitIncoming_offer_id').val($(this).data('id'));
      });

      $('.availability-popup').on('click', '.avail', function() {
        $.overlayLoader(false, $(this).closest('.popup'));
      });
    });
  });
  //]]>
</script>