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
        <th>
          <span>
            <?php echo $parameter->name?>
            <i class="text-hint hint-anchor">
              <div class="text-hint__content hint-content">
                <div class="text-container">
                  <p>После того, как вы сделаете заказ в нашем магазине, мы проверим, достаточно ли товара на складе поставщика и свяжемся с вами.<br>Не волнуйтесь, мы всегда предложим альтернативу или сориентируем по сроку готовности вашего заказа, если по какой-то причине выбранного товара не окажется в наличии.</p>
                </div>
              </div>
            </i>
          </span>
        </th>
        <td>
          <?php echo $parameter->value?>
          <i class="text-hint hint-anchor">
            <div class="text-hint__content hint-content">
              <div class="text-container">
                <p>После того, как вы сделаете заказ в нашем магазине, мы проверим, достаточно ли товара на складе поставщика и свяжемся с вами.<br>Не волнуйтесь, мы всегда предложим альтернативу или сориентируем по сроку готовности вашего заказа, если по какой-то причине выбранного товара не окажется в наличии.</p>
              </div>
            </div>
          </i>
        </td>
      </tr>
  <?php } ?>
 </table>
  <?php if( count($parameters) > 10 ) {?>
    <button class="product-card__params-toggler js-toggle-all-params"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
  <?php }?>
<?php }?>
