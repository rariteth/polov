<?php
/**
 * @var ProductOffer[] $offers
 */
?>

<table style="width: 100%">
  <?php foreach(array_chunk($offers, 2) as $part) { ?>
    <tr>
      <?php for($i = 0; $i < 2; $i++) { ?>
        <?php if( $offer = Arr::get($part, $i) ) { ?>
          <th>
            <?php echo Arr::get($offer->getParameter(ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER), 'variant_name')?>
          </th>
          <td>
            <?php if( $parameter = $offer->getParameter(ProductOfferParam::SIZE_PRODUCER_BIKES_OFFER) ) { ?>
              (<?php echo $parameter['variant_name']?>)
            <?php } ?>
          </td>
        <?php } else { ?>
          <th></th><td></td>
        <?php } ?>
      <?php } ?>
    </tr>
  <?php } ?>
</table>