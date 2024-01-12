<?php if( $reviewsUrl = $this->getReviews() ) { ?>
  <section class="reviews-section">
  <div class="reviews-section__header">
    <div class="caption">Отзывы</div>
    <a class="reviews-section__more-link" href="<?php echo $this->createUrl('review/index')?>">Смотреть все <i class="icon"></i></a>
  </div>
  <div class="reviews-list reviews-list--with-popup js-reviews-slider">
    <?php foreach($reviewsUrl as $review_item){ ?>
      <div class="item">
        <div class="item__header">
          <div class="item__name js-name"><?php echo $review_item->author_name;?></div>
          <div class="item__date js-date"><?php echo $review_item->getDateTime()->format('d.m.Y');?></div>
        </div>
        <div class="item__body text-container">
          <div class="item__text js-text">
            <?php echo $review_item->text;?>
          </div>
          <?php if(strlen($review_item->text)> 1020){?>
            <a href="#reviews-popup" class="reviews-list__read-more js-reviews-list__read-more js-overlay">Читать далее</a>
          <?php } ?>
        </div>
      </div>
    <?php } ?>
  </div>
  </section>
<?php } ?>

<?php echo Yii::app()->css->link('reviews-critical.css')?>