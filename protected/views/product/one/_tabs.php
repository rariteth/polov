<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 * @var News[] | array $reviews  Обзоры продукта
 * @var FActiveImage[] | array $documents Документы и инструкции
 * @var Product[] $services
 * @var ProductVideo[] | array $videos Видеоролики
 */
?>

<div class="wrapper not-mobile">
  <div class="product-card--menu menu">
    <ul>
      <?php if( !empty($model->content) ) { ?>
        <li class="active"><a href="#description" class="js-scroll-to">Описание</a></li>
      <?php } ?>
      <?php if( $parameters = $model->getParametersCard() ) { ?>
        <li><a href="#params" class="js-scroll-to">Характеристики</a></li>
      <?php } ?>
      <?php if( $relatedDataProvider->totalItemCount > 0 ) { ?>
        <li><a href="#accessories-list" class="js-scroll-to">Вам может понадобиться</a></li>
      <?php } ?>
      <?php if( !empty($reviews) ) { ?>
        <li><a href="#reviews" class="js-scroll-to">Обзоры</a></li>
      <?php } ?>
      <?php /* ?>
        <li><a href="#responses" class="js-scroll-to">Отзывы</a></li>
      <?php */ ?>
      <?php if( $similarDataProvider->totalItemCount ) { ?>
        <li><a href="#similar" class="js-scroll-to">Похожие <?php echo $model->isBike() ? 'велосипеды' : 'модели'?></a></li>
      <?php } ?>
      <?php if( !empty($services) ) {?>
        <li><a href="#services" class="js-scroll-to">Услуги</a></li>
      <?php } ?>
    </ul>
  </div>
</div>

<section class="product-card--section collapsed" id="description">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <?php if( !empty($model->content) ) { ?>
        <div class="product-card--description mobile-toggler js-mobile-toggler collapsed">
          <div class="inner">
            <div class="h2 bb half-m mobile-toggler--caption mobile-m0">Описание</div>
            <div class="mobile-toggler--body">
              <div class="text-container normal-m">
                <?php echo $model->content?>
              </div>

            </div>
          </div>
          <div class="product-card--description-phone-block mobile-toggler--body">
            <?php if( ViewHelper::contact() ) {?>
            <div class="phone-block-inner">
              <div>Есть вопросы?</div>
              <div>Звоните</div>
              <?php if( $phone = Arr::reset(ViewHelper::phones()) ) { ?>
              <a href="tel:<?php echo $phone->getClearPhone();?>"><span class="phone-code"><?php echo $phone->value;?></span><?php echo $phone->description;?></a>
              <?php } ?>
            </div>
            <?php } ?>

            <?php foreach($documents as $doc) { ?>
              <a href="<?php echo $doc->getAbsolutePath() ?>" target="_blank" rel="nofollow noopener" class="product-card--instruction btn gray-contour-btn pdf-icon-btn h36btn p15btn s15 light"><?php echo $doc->notice ?></a>
            <?php } ?>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<?php if( $parameters ) { ?>
  <?php $this->renderPartial('one/parameters/_parameters', CMap::mergeArray($_data_, array('parameters' => $parameters)))?>
  <?php /* это показывать только если есть геометрия ?>
    <div class="wrapper not-mobile">
      <hr />
    </div>
  <?php */ ?>
<?php } ?>

<?php if( !empty($model->partition->features) ) {?>


<div class="product-card--section product-card--shop-features-section mobile-toggler js-mobile-toggler collapsed">
  <div class="light-gray-body">
    <div class="wrapper">
      <div class="level-1-paddings">
        <div class="h2 bb normal-m mobile-toggler--caption mobile-m0">Преимущества Sportiv</div>
        <div class="mobile-toggler--body">
          <?php echo $model->partition->features;?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php }?>

<?php //$this->renderPartial('one/_geometry')?>

<?php if( $relatedDataProvider->totalItemCount > 0 ) { ?>
  <section class="gray-card-section mobile-toggler js-mobile-toggler top-indent" id="accessories-list">
    <div class="wrapper level-1-paddings">
      <div class="h2 bb mobile-toggler--caption">Вам может понадобиться</div>
      <div class="mobile-toggler--body">
        <?php $this->widget('FListView', array(
          'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
          'dataProvider' => $relatedDataProvider,
          'itemView' => '/product/_product_block',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>'
        ));?>
      </div>
    </div>
  </section>
<?php } ?>

<?php if(!empty($reviews)) { ?>
<section class="product-card--section mobile-toggler js-mobile-toggler" id="reviews">
  <div class="wrapper">
    <?php foreach($reviews as $review) { ?>
      <div class="level-1-paddings">
        <div class="h3 half-m mobile-m0 mobile-toggler--caption"><?php echo $review->name ?></div>

        <div class="mobile-toggler--body">
          <div class="text-container review-text-container normal-m">
            <?php $reviewPicture = $review->getImage() ?>
            <?php if($reviewPicture instanceof FActiveImage) { ?>
              <a href="<?php echo $this->createUrl('news/one', ['section' => $review->section->url, 'url' => $review->url]) ?>" class="product-card--review-image">
                <img src="<?php echo $reviewPicture ?>" alt="<?php echo $review->notice ?>" />
              </a>
            <?php } ?>
            <?php echo $review->notice ?>
          </div>

          <div class="text-right">
            <a href="<?php echo $this->createUrl('news/one', ['section' => $review->section->url, 'url' => $review->url]) ?>" class="btn gray-contour-btn h36btn p12btn more-btn s20">Читать дальше</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</section>
<div class="wrapper not-mobile">
  <hr />
</div>
<?php } ?>

<?php $this->renderPartial('one/_video', ['videos' => $videos])?>
<?php $this->renderPartial('one/_responses', ['model' => $model])?>

<?php if( $similarDataProvider->totalItemCount > 0 ) { ?>
  <section class="gray-card-section mobile-toggler js-mobile-toggler top-indent collapsed" id="similar">
    <div class="wrapper level-1-paddings">
      <div class="h2 bb mobile-toggler--caption">Похожие модели</div>
      <div class="mobile-toggler--body">
        <?php $this->widget('FListView', array(
          'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
          'dataProvider' => $similarDataProvider,
          'itemView' => '/product/_product_block',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>'
        ));?>
      </div>
    </div>
  </section>
<?php } ?>

<?php $this->renderPartial('/product/_services', array('services' => $services, 'buyButton' => true))?>
