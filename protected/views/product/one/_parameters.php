<?php
/**
 * @var Product $model
 * @var ProductParameterName[] $parameters
 * @var array $parametersNeedLink
 */
 ?>
<?php  if( $parameters ) { ?>
<table class="product-card__params">
  <?php foreach($parameters as $parameter) {?>
      <tr>
        <th><span><?php echo $parameter->name?></span></th>
        <td><?php echo $parameter->value?></td>
      </tr>
  <?php } ?>
 </table>
  <?php if( count($parameters) > 10 ) {?>
    <button class="product-card__params-toggler js-toggle-all-params"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
  <?php }?>
<?php }?>