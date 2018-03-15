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
    <div class="group fit-to-group<?php if( $tasteParam && count($tasteParam->values) < 1 ) echo " is-expanded";?>">
      <div class="group--caption">Подходит к:</div>
      <div class="group--body">
        <?php foreach($becameParam->values as $variant) {?>
          <div class="item">
            <?php /* <span style="background: <?php echo $variant->notice?>;"></span> */ ?>
            <?php echo $variant->name;?>
          </div>
        <?php }?>

        <?php if( count($becameParam->values) > 8 && count($tasteParam->values) > 0 ) {?>
          <div class="toggler js-toggle-extra-group"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
        <?php }?>
      </div>
    </div>
  <?php }?>

  <?php if( $tasteParam ) {?>
    <div class="group taste-group<?php if( $becameParam && count($becameParam->values) < 1 ) echo " is-expanded";?>">
      <div class="group--caption">Вкус:</div>
      <div class="group--body">
      <?php foreach($tasteParam->values as $variant) {?>
        <div class="item"><?php echo $variant->name;?></div>
      <?php }?>
      <?php if( count($tasteParam->values) > 6 && ($becameParam && count($becameParam->values) > 0) ) {?>
        <div class="toggler js-toggle-extra-group"><span class="collapsed-text">Еще</span><span class="expanded-text">Свернуть</span></div>
      <?php }?>
      </div>
    </div>
  <?php }?>
</div>
<?php }?>
