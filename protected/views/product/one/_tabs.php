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

<section class="product-card--section" id="description">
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

<div class="light-gray-body only desktop" style="padding: 30px 0">
  <div class="wrapper">
    <div class="h2 bb normal-m">Преимущества Sportiv</div>

    <div class="sportiv-features">
      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-1.png">
        </div>
        <div class="feature--caption">5 звезд на Яндекс.Маркете</div>
        <div class="feature--text">тысячи довольных<br>покупателей</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-2.png">
        </div>
        <div class="feature--caption">Бесплатная доставка, сборка и настройка</div>
        <div class="feature--text">велосипедов по Москве</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-3.png">
        </div>
        <div class="feature--caption">Доставка велосипедов в любой регион России</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-4.png">
        </div>
        <div class="feature--caption">Очень привлекательные цены,</div>
        <div class="feature--text">скидки, акции, подарки</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-5.png">
        </div>
        <div class="feature--caption">Огромный ассортимент:</div>
        <div class="feature--text">более 1000 моделей велосипедов всех типов на любой достаток,
          велоаксессуары, велозапчасти, велоэкипировка</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-6.png">
        </div>
        <div class="feature--caption">Крупнейший велосалон в Москве</div>
        <div class="feature--text">- более 500 моделей в наличии</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-7.png">
        </div>
        <div class="feature--caption">Своя мастерская</div>
        <div class="feature--text">гарантийного и послегарантийного ремонта</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-8.png">
        </div>
        <div class="feature--caption">Sportiv - официальный дилер многих марок</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-9.png">
        </div>
        <div class="feature--caption">Профессиональные консультации</div>
        <div class="feature--text">и подбор, вежливые продавцы</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-10.png">
        </div>
        <div class="feature--caption">Оплата любым удобным способом</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-11.png">
        </div>
        <div class="feature--caption">SMS-оповещение</div>
        <div class="feature--text">о статусе заказа</div>
      </div>

      <div class="feature">
        <div class="feature--icon">
          <img src="/i/new-feature-12.png">
        </div>
        <div class="feature--caption">Гибкие условия возврата,</div>
        <div class="feature--text">гарантийное обслуживание, дополнительная гарантия от магазина</div>
      </div>

      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
      <div class="feature-dummy"></div>
    </div>
  </div>
</div>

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
  <section class="gray-card-section mobile-toggler js-mobile-toggler top-indent" id="similar">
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
