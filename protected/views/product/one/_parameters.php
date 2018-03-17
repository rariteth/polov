<?php
/**
 * @var Product $model
 * @var ProductParameterName[] $parameters
 */
 ?>

<?php if( $parameters ) { ?>
  <div class="product-card--params spoiler js-spoiler">
    <div class="spoiler--header js-spoiler-anchor">
      Характеристики
      <i class="icon"></i>
    </div>
    <div class="spoiler--body js-spoiler-body">
      <table class="product-card--params-table">
        <?php foreach($parameters as $parameter) { ?>
          <tr>
            <th><?php echo $parameter->name?></th>
            <td><?php echo $parameter->value?></td>
          </tr>
        <?php }?>
      </table>
    </div>
  </div>
<?php } ?>