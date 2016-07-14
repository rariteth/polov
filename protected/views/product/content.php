<?php
/**
 * @var ProductController $this
 * @var FActiveRecord $model
 * @var array $_data_
 * @var Banner[] $banners
 * @var Banner[] $left_banners
 * @var FArrayDataProvider $dataProvider
 */
?>

<div class="wrapper">
  <div class="half-m">
    <?php $this->renderPartial('/_breadcrumbs');?>
  </div>

  <h1 class="h1 uppercase half-m"><?php echo Yii::app()->meta->setHeader($model->name)?></h1>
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

<div class="wrapper">
  <div class="nofloat">
    <aside class="left-aside">

      <?php $this->renderPartial('filter/_filters', $_data_);?>

      <?php if( !empty($left_banners) ) { ?>
      <?php foreach($left_banners as $banner) { ?>
        <?php if( !empty($banner->code) ) {?>
          <?php echo $banner->code;?>
        <?php } else { ?>
          <div class="m20 not-mobile">
            <?php $banner->render();?>
          </div>
        <?php } ?>
      <?php } ?>
      <?php } ?>

    </aside>

    <section class="main-section">
      <?php $this->widget('FListView', array(
        'id' => 'product_list',
        'itemsCssClass' => 'vitrine catalogue',
        'pagerCssClass' => 'pager fr',
        'columnsCount' => 4,
        'productDummy' => '<div class="product product-dummy"></div>',
        'dataProvider' => $dataProvider,
        'template' => $this->renderPartial('_list_template', $_data_, true),
        'sorterTemplate' => '_sorting',
        'itemView' => $this->getViewTemplate(),
        'ajaxUpdate' => 'left-filter, item-count',
        'ajaxVar' => null,
        'enableHistory' => true,
        'ajaxType' => 'post',
        'pager' => array(
          'class' => 'FLinkPager',
          'maxButtonCount' => 5,
        )));
      ?>
    </section>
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