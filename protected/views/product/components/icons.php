<?php
/**
 * @var FController $this
 * @var Product $data
 * @var int $index
 */
?>

<?php if( $icons = $data->getIcons(isset($limit)? $limit : null) ) {?>
  <?php foreach($icons as $icon) {?>
    <div class="<?php echo $icon['class'];?>" <?php echo !empty($icon['style']) ? ' style="'.$icon['style'].'"' : '';?>>
      <?php if( !empty($icon['hint']) ) {?>
        <div class="hint-content">
          <p class="bb black m3"><?php echo $icon['hint']['header'];?></p>
          <?php echo $icon['hint']['text'];?>
        </div>
      <?php }?>
      <?php if( !empty($icon['text']) ) {?>
          <?php echo $icon['text']?>
      <?php }?>
    </div>
    <?php }?>
<?php }?>
