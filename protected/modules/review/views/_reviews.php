<?php
/**
 * @var FController $this
 * @var FActiveDataProvider $reviewsDataProvider
 * @var float $reviewsAverageRating
 * @var FForm $reviewForm
 */
?>

<div class="tabs-panel product-page-section mobile-spoiler js-mobile-spoiler is-collapsed" id="responses">

  <div class="mobile-spoiler__caption js-mobile-spoiler-anchor">Отзывы</div>

  <div class="responses-section mobile-spoiler__body">

    <div class="responses-section__body">
      <?php if( $reviewsAverageRating ) {?>
        <div class="product-page-section__caption product-page-section__caption--nomargin">Рейтинг товара</div>
        <?php $this->renderPartial('/review/_rating', ['rating' => $reviewsAverageRating, 'cssClass' => 'responses-section__rating']);?>
      <?php }?>
      <?php
      $listView = $this->widget(FListView::class, [
        'id' => 'review_list',
        'dataProvider' => $reviewsDataProvider,
        'itemView' => '/review/_view_review',
        'template' => '{items}{pager}',
        'htmlOptions' => array('class' => 'responses-list'),
        'itemsCssClass' => 'list-view',
        'pagerCssClass' => 'pager',
        'enableHistory' => false,
        'ajaxType' => 'POST',
        'ajaxUpdate' => 'review_list',
      ]); ?>
    </div>



    <div class="responses-section__form-block">
      <div class="responses-section__form-caption">Оставить отзыв</div>
      <?php echo $reviewForm->render();?>
    </div>

  </div>

</div>