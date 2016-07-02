<?php
/**
 * @var ProductController $this
 * @var array $types
 * @var DataProviderList $dataProviderList
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="not-mobile index-action-links normal-m">
  <div class="wrapper group">
    <div class="half-width fl">
      <a href=""><img src="/f/images/cat-link-1.jpg" alt=""></a>
    </div>

    <div class="half-width fr">
      <a href=""><img src="/f/images/index-link-1.jpg" alt=""></a>
    </div>
  </div>
</div>

<?php $this->renderPartial('section/_filters_horizontal')?>

<div class="light-gray-body mobile-white-body">
  <div class="wrapper">

    <?php foreach($types as $typeId => $type) { ?>
      <?php if( $dataProvider = $dataProviderList->getDataProvider($typeId) ) { ?>

      <section class="bikes-category">
        <div class="bikes-category--header">
          <div class="caption-half">
            <div class="bikes-category--pic">
              <img src="/i/bikes-cat-1.png" alt="" />
            </div>
            <div class="bikes-category--caption">
              <?php echo $type['label'];?> (790)
            </div>
            <div class="bikes-category--link">
              <?php echo CHtml::link('Все модели', $type['url'])?>
            </div>
          </div>

          <div class="tags-half">
            <div class="inner">
              Популярные запросы:
              <a href="">Велосипеды для взрослых</a>
              <a href="">Трехколесные велосипеды</a>
              <a href="">Хардтейл</a>
              <a href="">Горные двухподвесы</a>
              <a href="">Велосипеды для кросс-кантри</a>
              <a href="">Трейл велосипеды</a>
              <a href="" class="more-tags js-more-tags">Еще...</a>
            </div>
          </div>
        </div>


        <?php $this->widget('FListView', array(
          'id' => 'product_list',
          'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
          'pagerCssClass' => 'pager fr',
          'columnsCount' => 5,
          'productDummy' => '<div class="product product-dummy"></div>',
          'dataProvider' => $dataProvider,
          'itemView' => '_product_block',
          ));
        ?>
      </section>

      <?php } ?>
    <?php } ?>

  </div>
</div>

<section class="product-card--section mobile-toggler js-mobile-toggler" id="reviews">
  <div class="wrapper">
    <div class="level-1-paddings">
      <div class="h3 uppercase half-m mobile-m0 mobile-toggler--caption">Обзор модельного ряда велосипедов-2016 в Sportiv</div>

      <div class="mobile-toggler--body">
        <div class="text-container review-text-container normal-m">
          <a href="" class="product-card--review-image">
            <img src="/f/images/review-1.jpg" alt="" />
          </a>
          <p>
            Самый главный и самый лучший продукт Kona. Я рад и горд, что купил его с такой
            большой скидкой. Они воплотили все мои мечты в этот трактор. Самые лучшие покрышки
            и обода, Schwinn Cruiser One Womens 2015 года разработан специально для женщин.
            В классе круизеров это начальная модель, которая предназначена для комфортного и
            удобного передвижения в условиях города и ровных дорог. Велосипед простой и удобный
            в управлении, без переключения передач. Бренд Schwinn основывается на традиционных
            и классических идеях, представленных в современном, улучшенном варианте. Модель
            доступна в трех цветах.
          </p>
          <p>
            Преимущества модели:
          </p>
          <ul>
            <li>
              Прочная стальная рама была создана с учетом особенностей, благодаря которым
              женщины чувствуют себя в седле более уверенно и естественно.
            </li>
            <li>
              Алюминиевые колеса 26 дюймов и жесткая стальная вилка, которые идеально подходят
              для городских и пригородных условий.
            </li>
            <li>
              Тормоз задний ножной, 1-скоростной режим. Это добавляет велосипеду надежность и
              простоту в использовании.
            </li>
            <li>
              Велосипед имеет широкое и мягкое подпружиненное седло и изогнутый руль с
              регулируемым подъемом, благодаря чему велосипед имеет повышенную
              комфортабельность.
            </li>
            <li>
              Модель оснащена длинными крыльями, подножкой, защитой цепи и педалями с
              отражателями.
            </li>
          </ul>
        </div>

        <div class="text-right">
          <a href="" class="btn gray-contour-btn h36btn p12btn more-btn s20">Читать дальше</a>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="extended-m">
  <?php $this->renderPartial('/product/_services')?>
</div>

<?php $this->renderPartial('/_shop_features')?>

<?php $this->renderPartial('/product/_seen')?>