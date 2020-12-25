<?php
/**
 * @var \argilla\modules\review\models\Review $data
 */
?>
<article class="item">
  <div class="item__name"><?php echo $data->author_name;?></div>
  <div class="item__date"><?php echo $data->getYiiDateTime('dd MMMM y');?></div>
  <?php $this->renderPartial('/review/_rating', ['rating' => $data->rating, 'cssClass' => 'item__rating rating-stars']);?>
  <?php if( $data->text_positive ) {?>
    <div class="item__pros">
      <?php echo $data->text_positive;?>
    </div>
  <?php }?>
  <?php if($data->text_negative) {?>
  <div class="item__cons">
    <?php echo $data->text_negative;?>
  </div>
  <?php }?>
  <div class="item__text">
    <?php echo $data->text;?>
  </div>
  <div class="item__emotions">
    <div class="emotion emotion--positive"><?php echo $data->like;?></div>
    <div class="emotion emotion--negative"><?php echo $data->dislike;?></div>
  </div>
</article>