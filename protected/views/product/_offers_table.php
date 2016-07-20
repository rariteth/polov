<?php
/**
 * @var ProductOffer[] $offers
 * @var ProductOffer $offer
 */
?>

<table style="width: 100%">
  <?php foreach(array_chunk($offers, 2) as $part) { ?>
    <tr>
      <?php for($i = 0; $i < 2; $i++) { ?>
        <?php if( $offer = Arr::get($part, $i) ) { ?>
          <th>
            <?php echo $offer->getShortNamePart(1)?>
          </th>
          <td>
            <?php echo $offer->getShortNamePart(2) ?>
          </td>
        <?php } else { ?>
          <th></th><td></td>
        <?php } ?>
      <?php } ?>
    </tr>
  <?php } ?>
</table>