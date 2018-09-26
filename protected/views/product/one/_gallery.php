<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var array $colors
 * @var array $companions
 */
?>

<div class="product-card--main-image js-gallery">
  <?php if ($image = $model->getImage()) { ?>
    <a href="<?php echo $image?>" class="js-gallery-item">
      <img src="<?php echo $image->big?>" alt="<?php echo $model->getHeader()?>" class="animate-image" />
    </a>
  <?php } ?>

  <?php if (!empty($companions)) {?>
    <div class="product-card--companions">
      <div class="product-card--companions-caption">Компаньоны (<?php echo count($companions)?> шт)</div>
      <div class="product-card--companions-slider-container">
        <div class="product-card--companions-slider js-gallery-slider">
          <?php foreach ($companions as $companion) {?>
            <a class="item js-toggle-companion" href="<?php echo $companion['url']?>" data-image="<?php echo $companion['image']?>" data-article="<?php echo $companion['articul']?>" data-price="<?php echo CHtml::encode(PriceHelper::price($companion['price'], ' <span class=\"currency\"><span>₽</span></span>', '<span class=\"call\">Спец. цена, звоните!</span>'))?>">
              <img src="<?php echo $companion['image']?>" alt="<?php echo CHtml::encode($companion['header']) ?>" title="<?php echo CHtml::encode($companion['header']) ?>" />
              <?php //echo $this->basket->ui->buttonAdd($companion, array('Купить', 'В корзину'), array('class' => 'product-card--buy-btn', 'href' => $this->createUrl('order/firstStep')), \argilla\collection\ui\BasketUI::BT_GO_TO_COLLECTION);?>
            </a>
          <?php }?>
        </div>
      </div>
    </div>
  <?php }?>

  <div class="companion-popup" id="companion-popup">
    <button class="companion-popup--close js-close-companion"></button>
    <div class="companion-popup--image js-companion-image"></div>
    <div class="companion-popup--buy-block">
      <div class="companion-popup--article">Арт. <span class="js-companion-article"></span></div>
      <div class="companion-popup--price"><span class="js-companion-price"></span></div>
      <a class="companion-popup--buy-button js-companion-link" href="">Купить</a>
    </div>
    <a class="companion-popup--card-link js-companion-link">Перейти в карточку</a>
  </div>
</div>
<?php $gallery = $model->getImages('gallery') ?>
<?php if (!empty($gallery)) { ?>
  <div class="product-card--gallery">
    <div class="product-card--gallery-caption">
      Фото в интерьере
    </div>
    <div class="product-card--gallery-slider-container">
      <div class="product-card--gallery-slider js-gallery-slider js-gallery">
        <?php foreach ($gallery as $image) { ?>
          <a class="item js-gallery-item" href="<?php echo $image?>">
            <img src="<?php echo $image->pre?>" alt="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>" title="Фото товара <?php echo CHtml::encode($model->getHeader()) ?>" />
          </a>
        <?php } ?>
      </div>
    </div>
  </div>
<?php } ?>

<?php if (!empty($colors)) {?>
  <div class="product-card--gallery">
    <div class="product-card--gallery-caption">
      В другом цвете
    </div>
    <div class="product-card--gallery-slider-container">
      <div class="product-card--gallery-slider js-gallery-slider">
        <?php foreach ($colors as $color) {?>
          <a class="item<?php echo $color['active'] ? ' active' : ''?>" href="<?php echo $color['url'];?>">
            <img src="<?php echo $color['image'];?>" alt="<?php echo CHtml::encode($color['header']) ?>" title="<?php echo CHtml::encode($color['header']) ?>" />
          </a>
        <?php }?>
      </div>
    </div>
  </div>
<?php }?>