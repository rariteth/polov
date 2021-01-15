<?php
/**
 * @var string|null $hint
 */
?>
<?php if( !empty($hint) ) {?>
  <!--noindex-->
  <i class="text-hint hint-anchor">
    <div class="text-hint__content hint-content">
      <div class="text-container">
        <?php echo $hint;?>
      </div>
    </div>
  </i>
  <!--/noindex-->
<?php }?>
