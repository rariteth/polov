<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var DataProviderList $dataProviderList
 * @var array $tags
 */
?>

<div class="wrapper">
  <div class="normal-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>
</div>

<div class="wrapper categories-list normal-m">
  <a href="">Горные</a>
  <a href="">Городские</a>
  <a href="">Женские</a>
  <a href="">Детские/Подростковые</a>
  <a href="">Универсальные</a>
  <a href="">Гоночные</a>
  <a href="">Складные</a>
  <a href="">Фэтбайки</a>
  <a href="">Уцененные велосипеды</a>
</div>

<?php if( !empty($banners) ) { ?>
  <div class="not-mobile index-action-links normal-m">
    <div class="wrapper group">
      <?php foreach($banners as $i => $banner) { ?>
        <div class="half-width <?php echo $i % 2 ? 'fl' : 'fr'?>">
          <a href="<?php echo $banner->url?>"><img src="<?php echo $banner->image?>" alt=""></a>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<?php $this->renderPartial('section/_filters_horizontal', array('filter' => $this->getFilter()))?>

<div class="light-gray-body mobile-white-body">
  <div class="wrapper">

    <?php foreach($types as $type) { ?>
      <?php if( $dataProvider = $dataProviderList->getDataProvider($type->id) ) { ?>

      <section class="bikes-category">
        <div class="bikes-category--header">
          <div class="caption-half">
            <?php if( $image = $type->image ) { ?>
            <div class="bikes-category--pic">
              <img src="<?php echo $type->image?>" alt="" />
            </div>
            <?php } ?>
            <div class="bikes-category--caption">
              <?php echo $type->name;?>
            </div>
            <div class="bikes-category--link">
              <?php echo CHtml::link('Все модели', array('product/type', 'type' => $type->url))?>
            </div>
          </div>

          <?php if( !empty($tags[$type->id]) ) { ?>
          <div class="tags-half">
            <div class="inner">
              Популярные запросы:
              <?php foreach($tags[$type->id] as $tag) { ?>
                <a href="<?php echo $this->createUrl('product/tag', array('id' => $tag['id']))?>"><?php echo $tag['name']?></a>
              <?php } ?>
              <?php /*?><a href="" class="more-tags js-more-tags">Еще...</a><?php */?>
            </div>
          </div>
          <?php } ?>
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

<?php //$this->renderPartial('/product/_seen')?>