<?php
/**
 * @var \argilla\modules\review\models\Review $data
 */
?>
<div class="item">
  <div class="item__header">
    <div class="item__name"><?php echo $data->author_name;?></div>
    <div class="item__date"><?php echo $data->getDateTime()->format('d.m.Y');?></div>
  </div>
  <div class="item__body text-container">
    <?php echo $data->text;?>
  </div>
</div>