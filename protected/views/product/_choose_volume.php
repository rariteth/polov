<?php
/**
 * @var FController $this
 * @var Product $data
 * @var array $_data_
 */
?>
<?php if( $volumes = $data->getRelatedData()->getVolumes() ) {?>
  <dl class="param">
    <dt class="product--param-name">Объем</dt>
    <dd class="product--param-value">
      <div class="product--choice-param">
        <?php foreach($volumes as $volume) {?>
          <label class="js-choose-volume item js-radio<?php echo ($volume['id'] == $data->id ? ' is-checked' : '')?>" data-url="<?php echo $volume['url'];?>">
            <?php echo $volume['label'];?>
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

<?php Yii::app()->clientScript->registerScript('chooseVolume#Script', "
    $('body').on('click', '.js-choose-volume', function(e) {
      e.preventDefault();
      var url = $(this).data('url');
      var self = $(this);
      $.mouseLoader(true);
      $.post(url, {}, function(response) {
        self.closest('.product').replaceWith(response);
        $.mouseLoader(false);
      });      
    });
", SClientScript::POS_READY);?>
