<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="footer--counters">
    <?php foreach($this->counters as $counter) {?>
      <?php echo $counter?>
    <?php } ?>
  </div>
</footer>

<?php $this->renderPartial('/popups/popups'); ?>