<?php
/**
 * @var BLogViewController $this
 * @var array $navigation
 * @var string $dataLog
 * @var string $index
 */
?>

<div class="nav-tabs-custom">
  <?php Yii::app()->controller->widget('bootstrap.widgets.TbMenu', $navigation)?>

  <div class="tab-content">
    <?php echo $dataLog;?>
  </div>
</div>