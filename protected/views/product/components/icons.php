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
          <div class="text-container">
            <span class="bb m3" style="display: block"><?php echo $icon['hint']['header'];?></span>
            <?php echo $icon['hint']['text'];?>
          </div>
        </div>
      <?php }?>
      <?php if( !empty($icon['text']) ) {?>
          <?php echo $icon['text']?>
      <?php }?>
    </div>
    <?php }?>
<?php }?>
