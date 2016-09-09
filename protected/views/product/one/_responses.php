<section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="responses">
  <div class="wrapper">
    <div class="level-1-paddings">
      <div class="h3 bb half-m mobile-m0 mobile-toggler--caption">Отзывы</div>
    </div>
  </div>

  <div class="mobile-toggler--body">
    <div class="wrapper">
      <div class="level-1-paddings">
        <?php echo Yii::app()->cackle->comments($model);?>
      </div>
    </div>
  </div>
</section>