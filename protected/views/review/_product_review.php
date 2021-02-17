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
  <?php if( $data->text_positive ) {?>
    <div class="item__section">
      <div class="item__section-caption">Плюсы</div>
      <div class="item__section-text">
        <p>
          <?php echo $data->text_positive;?>
        </p>
      </div>
    </div>
  <?php }?>
  <?php if($data->text_negative) {?>
    <div class="item__section">
      <div class="item__section-caption">Минусы</div>
      <div class="item__section-text">
        <p>
          <?php echo $data->text_negative;?>
        </p>
      </div>
    </div>
  <?php }?>

  <div class="item__section">
    <div class="item__section-caption">Комментарий</div>
    <div class="item__section-text">
      <p>
        <?php echo $data->text;?>
      </p>
    </div>
  </div>
</div>