<?php
/**
 * @var ProductType[] $types
 * @var FActiveDataProvider $dataProvider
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

<div class="catalogue-sort-block wrapper normal-m">
  <div class="sort-item">
    <span class="price-inp-label">Цена от</span> <input class="inp price-inp" value="0" />
    <span class="price-inp-label">до</span> <input class="inp price-inp" value="1000000" /> <span class="price-inp-label">руб.</span>
  </div>

  <div class="sort-item gray-select">
    <select>
      <option selected disabled>Сортировка</option>
      <option>Сначала дешевые</option>
      <option>Сначала популярные</option>
    </select>
  </div>

  <div class="sort-item gray-select">
    <select>
      <option selected disabled>Показывать по</option>
      <option>12</option>
      <option>24</option>
      <option>36</option>
    </select>
  </div>

  <a href="" class="btn black-btn p15btn s14 show-more-btn">Показать популярные фильтры</a>
</div>

<div class="catalogue-selection-block">
  <div class="wrapper">
    <div class="items-container">
      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Возраст</option>
          <option>8 лет</option>
          <option>12 лет</option>
          <option>14 лет</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Тип</option>
          <option>Городской</option>
          <option>Горный</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Стиль катания</option>
          <option>Триал</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Возраст ребенка</option>
          <option>8 лет</option>
          <option>12 лет</option>
          <option>14 лет</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Амортизация</option>
          <option>Хардтейл</option>
          <option>Двухподвес</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Материал рамы</option>
          <option>Алюминий</option>
          <option>Карбон</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Модельный год</option>
          <option>2014</option>
          <option>2015</option>
          <option>2016</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Задний тормоз</option>
          <option>Гидравлика</option>
          <option>Обода</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Передний тормоз</option>
          <option>Гидравлика</option>
          <option>Обода</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Низкая рама (женский)</option>
          <option>нет</option>
          <option>да</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Диаметр колес</option>
          <option>26"</option>
          <option>27.5"</option>
          <option>29"</option>
        </select>
      </div>

      <div class="selection-item gray-select">
        <select>
          <option selected disabled>Цвет</option>
          <option>Синий</option>
          <option>Красный</option>
          <option>Черный</option>
        </select>
      </div>

      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
      <div class="selection-item dummy"></div>
    </div>

    <a href="#" class="btn white-contour-btn thick-border p15btn s14 clear-btn js-clear-filters">Очистить фильтры</a>
  </div>
</div>

<div class="light-gray-body mobile-white-body">
  <div class="wrapper">

    <?php foreach($types as $type) {?>
      <section class="bikes-category">
        <div class="bikes-category--header">
          <div class="caption-half">
            <div class="bikes-category--pic">
              <img src="/i/bikes-cat-1.png" alt="" />
            </div>
            <div class="bikes-category--caption">
              <?php echo $type->name;?> (790)
            </div>
            <div class="bikes-category--link">
              <a href="">Все модели</a>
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

    <?php }?>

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