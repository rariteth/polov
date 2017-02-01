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
    <?php $this->renderPartial('one/_schemaOrg', [
      'name' => $model->getName(),
      'description' => $model->content ? $model->content : $model->notice,
      'image' => $model->getImage(),
      'price' => $model->getPrice(),
      'available' => $model->isAvailable(),
    ]) ?>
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
        <?php echo $this->compare->ui->buttonAdd($model, null, array('class' => 'btn compare-btn'))?>
        <?php echo $this->favorite->ui->buttonAdd($model, null, array('class' => 'btn fav-btn'), argilla\collection\ui\CollectionUI::BT_TOGGLE)?>

        <script type="text/javascript" src="//yastatic.net/es5-shims/0.0.2/es5-shims.min.js" charset="utf-8"></script>
        <script type="text/javascript" src="//yastatic.net/share2/share.js" charset="utf-8"></script>
        <div class="ya-share2"
             data-services="vkontakte,facebook,odnoklassniki,moimir,twitter,lj"
             data-title="<?php echo CHtml::encode($model->getHeader())?>"
             data-image="<?php echo ($image = $model->getImage()) ? $image->getAbsolutePath() : ''?>"
             data-description="<?php echo CHtml::encode(strip_tags($model->notice))?>"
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

<?php $this->renderPartial('one/_buy_cheaper', $_data_)?>

<div class="popup delivery-calc-popup" id="delivery-calc-popup">
  <span class="popup--close js-popup-close"></span>

  <div class="js-ajax-data">
    <img src="/i/ajax/big_loader_white.gif" alt="Загрузка" class="ajax-placeholder" />
  </div>
</div>

<?php /** МАРКЕТИНГ */ ?>
<img style="display:none;" src="//a.marketgid.com/auto.gif?sid=95077&eid=<?php echo $model->id ?>&type=c&partner=134789">
