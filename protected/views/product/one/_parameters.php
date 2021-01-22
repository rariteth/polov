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
            <?php if( $parameter->notice ) {?>
            <!--noindex-->
            <i class="text-hint hint-anchor">
              <div class="text-hint__content hint-content">
                <div class="text-container">
                  <?php echo $parameter->notice;?>
                </div>
              </div>
            </i>
            <!--/noindex-->
            <?php }?>
          </span>
        </th>
        <td>
          <?php echo $parameter->is('valueWithUrl') ? $parameter->getProperty('valueWithUrl') : $parameter->value?>
          <?php if( $parameter->variant && $parameter->variant->hint ) {?>
          <!--noindex-->
          <i class="text-hint hint-anchor">
            <div class="text-hint__content hint-content">
              <div class="text-container">
                <?php echo $parameter->variant->hint?>
              </div>
            </div>
          </i>
          <!--/noindex-->
          <?php }?>
        </td>
      </tr>
  <?php } ?>
 </table>
  <?php if( count($parameters) > 10 ) {?>
    <button class="product-card__params-toggler js-toggle-all-params"><span class="collapsed-text">Показать ещё</span><span class="expanded-text">Свернуть</span></button>
  <?php }?>
<?php }?>
