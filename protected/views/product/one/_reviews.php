<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $_data_
 * @var Product $model
 */
?>
<div class="responses-section js-mobile-spoiler is-collapsed">
  <div class="js-mobile-spoiler-anchor only-mobile">Отзывы</div>

  <div class="responses-section--body js-mobile-spoiler-body">
    <div class="responses-section--caption h2 bb uppercase m10">Отзывы о покупке <?php echo $model->getHeader();?></div>

    <?php echo Yii::app()->cackle->reviews($model);?>

    <?php /*
    <div class="responses-section--rating">9.6</div>
    <div class="responses-section--intro">
      <p>Оставляй отзывы и копи бонусные баллы, которыми можно расплачиваться за покупку. Каждый отзыв равен 50 баллам, то есть 50 рублям!</p>
      <p>Каждый отзыв проходит модерацию. Нам нужны качественные отзывы. Дополнительные 50 бонусов начисляем за качество отзывов.</p>
    </div>
    <div class="responses-section--list">
      <div class="response">
        <div class="response--name">
          Елена
        </div>
        <div class="response--rating">
          <span class="response-rating--value">10</span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
        </div>
        <div class="response--text">
          Очень приятное, мягкое вино
        </div>
        <time dateime="2017-02-15" class="response--date">15.02.2017</time>
      </div>

      <div class="response">
        <div class="response--name">
          Антон
        </div>
        <div class="response--rating">
          <span class="response-rating--value">10</span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
        </div>
        <div class="response--text">
          Просто потрясающее вино. Одно из лучших в своем ценовом сегменте.
        </div>
        <time dateime="2017-02-15" class="response--date">15.02.2017</time>
      </div>

      <div class="response">
        <div class="response--name">
          Елена
        </div>
        <div class="response--rating">
          <span class="response-rating--value">10</span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
          <span class="response-rating--star"></span>
        </div>
        <div class="response--text">
          Очень приятное, мягкое вино
        </div>
        <time dateime="2017-02-15" class="response--date">15.02.2017</time>
      </div>
    </div>
 */?>
  </div>
</div>