<?php
/**
 * @var Product $model
 * @var ProductParameterName[] $parameters
 * @var array $parametersNeedLink
 */
 ?>
<?php if( $parameters ) { ?>
  <?php $parts = Arr::divide($parameters, 2) ?>

  <div class="product-card--params mobile-spoiler js-mobile-spoiler">
    <div class="product-card--params-caption mobile-spoiler-header js-mobile-spoiler-anchor"><span>Характеристики</span></div>
    <div class="product-card--params-content mobile-spoiler-body js-mobile-spoiler-body">

      <?php foreach($parts as $part) {?>
        <?php if( $part ) { ?>
          <table class="product-card--params-list">
            <?php foreach($part as $parameter) { ?>
              <tr>
                <th><?php echo $parameter->name?>:</th>
                <td><?php echo $parameter->value?></td>
              </tr>
            <?php }?>
          </table>
        <?php } ?>
      <?php } ?>

    </div>
  </div>
<?php }?>