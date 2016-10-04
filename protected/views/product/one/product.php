<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $colorsDataProvider
 * @var array $_data_
 * @var Product $product
 * @var Product[] $services
 */
?>

<div class="wrapper level-1-paddings">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper level-1-paddings">
  <div class="product-card normal-m">
    <div class="product-card--image-block js-gallery">
      <div class="group half-m">
        <?php ViewHelper::header($model->getHeader(), 'h1', array('class' => 'h1 uppercase medium half-m'))?>

        <div class="s15">
          <?php if( !empty($model->articul) ) { ?>
          арт. <?php echo $model->articul?>
          <?php } ?>

          <div class="product--icons inline">
            <?php ViewHelper::showProductIcons($model, true)?>

            <?php if( $yearList = $model->getAssociationYearList() ) {?>
              <div class="model-years">
                Модельные года:
                <?php foreach($yearList as $year => $url) {?>
                  <a href="<?php echo $url;?>"><?php echo $year;?></a>
                <?php }?>
              </div>
            <?php }?>
          </div>
        </div>
      </div>

      <div class="product-card--main-image-container m30<?php if( $features = $model->getFeatures() ) echo " with-features" ?>">
        <?php if( $image = $model->getImage() ) { ?>
          <div class="product-card--main-image-wrapper">
            <a href="<?php echo $image?>" class="product-card--main-image js-gallery-item">
              <img src="<?php echo $image->big?>" <?php ViewHelper::echoIfNotEmpty(ViewHelper::isBigImage($image), " data-large='{$image}'")?>  alt="<?php echo $model->getHeader()?>" class="animate-image" />
              <?php ViewHelper::showFakeIcon($model);?>
            </a>
            <?php /* ?>
            <div class="js-card-features" style="display: none">
              <span class="feature-point js-feature-point" style="top: 38%; left: 81%">
                <span>
                  <span class="close js-feature-point-close"></span>
                  Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят для городских и пригородных условий.
                </span>
              </span>

              <span class="feature-point js-feature-point" style="top: 8%; left: 43%">
                <span>
                  <span class="close js-feature-point-close"></span>
                  Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с регулируемым подъемом, благодаря чему велосипед имеет повышенную комфортабельность.
                </span>
              </span>
            </div>
            <?php */ ?>
          </div>
        <?php } ?>

        <?php $this->renderPartial('one/_features', $_data_)?>
      </div>

      <div class="normal-m group">

        <?php if( $model->getFeatures() ) { ?>
          <a href="#" class="not-mobile fl product-features-link js-toggle-product-features active"><span>Показать особенности</span><span>Скрыть особенности</span></a>
        <?php } ?>

        <?php if( $images = $model->getImages('gallery') ) { ?>
          <div class="text-center">
            <div class="product-card--gallery">
              <div class="js-card-gallery-slider">
                <?php foreach($images as $image) { ?>
                  <a href="<?php echo $image?>" class="item js-gallery-item">
                    <img src="<?php echo $image->small?>" alt="" />
                  </a>
                <?php } ?>
              </div>
              <span class="tos-prev" id="card-gallery-prev"></span>
              <span class="tos-next" id="card-gallery-next"></span>
            </div>
          </div>
        <?php } ?>
      </div>

      <?php /*
      <div class="product-card--shop-features not-mobile">
        <div class="feature">
          <div class="feature--icon">
            <img src="/i/shop-feature-icon-1.png" alt="" />
          </div>
          <div class="feature--text">
            Бесплатная доставка, сборка и настройка<br />
            велосипедов и тренажеров по Москве
          </div>
        </div>

        <div class="feature">
          <div class="feature--icon">
            <img src="/i/shop-feature-icon-2.png" alt="" />
          </div>
          <div class="feature--text">
            Доставка по всей России<br />
            бесплатно или со скидкой
          </div>
        </div>

        <div class="feature">
          <div class="feature--icon">
            <img src="/i/shop-feature-icon-3.png" alt="" />
          </div>
          <div class="feature--text">
            Крупнейший веломагазин<br />
            в Москве! 600 кв. м. велосипедов!
          </div>
        </div>
      </div>
       */ ?>

      <?php $this->renderPartial('_remainders', array('data' => $model));?>

      <div class="product-card--action-buttons">
        <?php if( ViewHelper::isBigImage($model->image) ) {?>
          <a class="btn zoom-btn js-card-zoom" href="#"></a>
        <?php }?>
        <?php echo $this->compare->buttonAdd($model, null, array('class' => 'btn compare-btn'))?>
        <?php echo $this->favorite->buttonAdd($model, null, array('class' => 'btn fav-btn'), FFavorite::BT_TOGGLE)?>

        <script type="text/javascript" src="//yastatic.net/es5-shims/0.0.2/es5-shims.min.js" charset="utf-8"></script>
        <script type="text/javascript" src="//yastatic.net/share2/share.js" charset="utf-8"></script>
        <div class="ya-share2"
             data-services="vkontakte,facebook,odnoklassniki,moimir,twitter,lj"
             data-title="<?php echo echo CHtml::encode($model->getHeader())?>"
             data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
             data-description="<?php echo CHtml::encode($model->content)?>"
             data-limit="0">
        </div>

      </div>

      <?php if( $model->getColorDataProvider()->totalItemCount ) {?>
        <div class="product-card--other-colors-wrapper">
          <div class="product-card--other-colors js-other-colors-carousel">
            <div class="product-card--other-colors-carousel">
              <div class="inner">
                <?php $currentColorParameter = $model->getParameterByKey('color')?>
                <?php $currentColor = isset($currentColorParameter->variant) ? $currentColorParameter->variant->id : null ?>
                <?php foreach($model->getColorDataProvider()->getData() as $product) {?>
                  <?php if( $color = $product->getParameterByKey('color') ) {?>
                    <a href="<?php echo $product->getUrl();?>" class="<?php echo $color->variant->id == $currentColor ? 'active' : ''?>" style="background: <?php echo $color->variant->notice?>" title="<?php echo $product->getHeader()?>"></a>
                  <?php }?>
                <?php }?>
              </div>
            </div>
            <span class="carousel-prev"></span>
            <span class="carousel-next"></span>
          </div>
        </div>
      <?php }?>

    </div>

    <?php $this->renderPartial('one/price_block/_price_block', $_data_);?>
  </div>
</div>

<?php $this->renderPartial('one/_tabs', $_data_)?>

<?php /*if( $model->better_price ) { ?>
  <div class="cheaper-popup">
    <span class="cheaper-popup--close"></span>

    <div class="s18 uppercase bb m15 cheaper-popup--caption">Вы можете купить этот велосипед дешевле!</div>
    <div class="s16 m15">
      Подробная информация<br>
      у наших консультантов.
    </div>
    <form class="cheaper-form" action="/" method="post">
      <div class="form-row">
        <div class="form-label">
          <label for="cheaper-phone">Телефон</label>
        </div>
        <div class="form-field">
          <input type="tel" class="inp" id="cheaper-phone">
        </div>
      </div>
      <div class="form-submit">
        <input type="submit" value="Жду звонка" class="btn blue-btn h33btn">
      </div>
    </form>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      $(function() {
        if ( IS_MOBILE_WIDTH() ) return;

        setTimeout(function() {
          $('.cheaper-popup').fadeIn();
        }, 20000);

        $('.cheaper-popup--close').click(function() {
          $('.cheaper-popup').fadeOut();
        });
      });
    });
  </script>
<?php } */?>

<div class="popup delivery-calc-popup" id="delivery-calc-popup">
  <span class="popup--close js-popup-close"></span>

  <div class="s19 bb uppercase m20">
    Стоимость доставки в <a href="#region-choice-popup" class="blue js-overlay">Севастополь</a>
  </div>

  <table class="delivery-calc-table m20">
    <tr>
      <td><img src="/i/delivery-company-1.png"></td>
      <td>6 дней <span class="s24 bb">от 800 руб.</span></td>
    </tr>
    <tr>
      <td><img src="/i/delivery-company-2.png"></td>
      <td>5 дней <span class="s24 bb">от 850 руб.</span></td>
    </tr>
    <tr>
      <td><img src="/i/delivery-company-3.png"></td>
      <td>2 дня <span class="s24 bb">от 1 150 руб.</span></td>
    </tr>
  </table>

  <div class="s12">
    <p class="m5">
      Точную стоимость доставки и сроки Вам сообщит наш менеджер в ближайшее время
    </p>
    <p>
      Оплата доставки осуществляется во время получения товара от транспортной компании
    </p>
  </div>
</div>