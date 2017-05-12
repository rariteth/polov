<?php
/**
 * @var FController $this
 * @var Product $data
 * @var array $_data_
 */
?>
<?php $becameParam = $data->getParameterByKey('became') ?>
<?php $tasteParam = $data->getParameterByKey('taste') ?>
<?php if( $becameParam || $tasteParam ) {?>
<div class="product--extra-column">
  <?php if( $becameParam ) {?>
    <div class="group fit-to-group">
      <div class="group--caption">Подходит к:</div>
      <div class="group--body">
        <?php foreach($becameParam->values as $variant) {?>
          <div class="item"><span style="background: <?php echo $variant->notice?>;"></span><?php echo $variant->name;?></div>
        <?php }?>

        <?php if( count($becameParam->values) > 8 ) {?>
          <div class="toggler js-toggle-extra-group"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
        <?php }?>
      </div>
    </div>
  <?php }?>

  <?php if( $tasteParam ) {?>
    <div class="group taste-group">
      <div class="group--caption">Вкус:</div>
      <div class="group--body">
      <?php foreach($tasteParam->values as $variant) {?>
        <div class="item"><?php echo $variant->name;?></div>
      <?php }?>
      <?php if( count($tasteParam->values) > 6 ) {?>
        <div class="toggler js-toggle-extra-group"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
      <?php }?>
      </div>
    </div>
  <?php }?>
</div>
<?php }?>
