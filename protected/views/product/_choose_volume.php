<?php
/**
 * @var FController $this
 * @var Product $data
 * @var array $_data_
 */
?>
<?php if( $volumes = $data->getRelatedProductManager()->getVolumes() ) {?>
  <dl class="param">
    <dt class="product--param-name">Объем</dt>
    <dd class="product--param-value">
      <div class="product--choice-param">
        <?php foreach($volumes as $volume) {?>
          <label class="item js-radio">
            <?php echo $volume['label'];?>
            <input type="radio" name="product-<?php echo $data->id?>-volume" />
          </label>
        <?php }?>
<!--        <label class="item js-radio">
          500 мл
          <input type="radio" name="product-<?php /*echo $data->id*/?>-volume" />
        </label>
        <label class="item js-radio">
          750 мл
          <input type="radio" checked name="product-<?php /*echo $data->id*/?>-volume" />
        </label>
        <label class="item js-radio">
          15 000 мл
          <input type="radio" name="product-<?php /*echo $data->id*/?>-volume" />
        </label>-->
      </div>
    </dd>
  </dl>
<?php }?>