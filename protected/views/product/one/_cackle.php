<?php
/**
 * @var Product $model
 */
?>

<div class="product-card--responses">
  <div class="product-card--responses-hint">
    Используете этот товар, знаете его плюсы и минусы?<br> Поделитесь мнением с другими пользователями.
  </div>
  <div class="spoiler js-mobile-spoiler is-collapsed-on-mobile">
    <div class="spoiler--header js-mobile-spoiler-anchor">
      Отзывы
      <i class="icon only-mobile"></i>
    </div>
    <div class="spoiler--body js-mobile-spoiler-body">
      <?php echo Yii::app()->cackle->comments($model);?>
    </div>
  </div>
</div>