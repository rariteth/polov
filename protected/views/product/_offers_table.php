<?php
/**
 * @var ProductOffer[] $offers
 * @var Product $data
 * @var ProductOffer $offer
 */
?>

<?php if( !empty($offers) && $data->hasSizeParameters() ) { ?>
<div class="vertical-group">
  <div class="s13 bb m3">Размеры в наличии:</div>
  <div class="product-details--sizes">
    <table style="width: 100%">
      <?php foreach(array_chunk($offers, 2) as $part) { ?>
        <tr>
          <?php for($i = 0; $i < 2; $i++) { ?>
            <?php if( $offer = Arr::get($part, $i) ) { ?>
              <th>
                <?php echo $offer->getShortNamePart(1)?>
              </th>
              <td >
                <span class="nn s12"><?php echo $offer->getShortNamePart(2, !empty($short) ? '' : 'рост ') ?></span>
              </td>
            <?php } else { ?>
              <th></th><td></td>
            <?php } ?>
          <?php } ?>
        </tr>
      <?php } ?>
    </table>
  </div>
</div>
<?php } ?>