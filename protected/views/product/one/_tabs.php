<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var array $_data_
 */
?>

<div class="wrapper not-mobile">
  <div class="product-card--menu menu">
    <ul>
      <li class="active"><a href="#description" class="js-scroll-to">Описание</a></li>
      <li><a href="#params" class="js-scroll-to">Характеристики</a></li>
      <li><a href="#services" class="js-scroll-to">Услуги</a></li>
      <li><a href="#reviews" class="js-scroll-to">Обзоры</a></li>
      <li><a href="#responses" class="js-scroll-to">Отзывы</a></li>
      <li><a href="#similar" class="js-scroll-to">Похожие товары</a></li>
      <li><a href="#accessories" class="js-scroll-to">Аксессуары</a></li>
    </ul>
  </div>
</div>

<section class="product-card--section" id="description">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <?php if( $images = $model->getImages('gallery') ) { ?>
        <div class="product-card--gallery js-gallery">
          <?php foreach($images as $image) { ?>
            <a href="<?php echo $image?>" class="item js-gallery-item">
              <img src="<?php echo $image->pre?>" alt="" />
            </a>
          <?php } ?>
        </div>
      <?php } ?>

      <?php if( !empty($model->notice) ) { ?>
        <div class="product-card--description mobile-toggler js-mobile-toggler collapsed">
          <div class="h3 uppercase half-m mobile-toggler--caption mobile-m0">Описание</div>
          <div class="mobile-toggler--body">
            <div class="text-container normal-m">
              <?php echo $model->notice?>
            </div>

            <div class="group">
              <div class="l-main">
                <a href="" class="btn gray-contour-btn pdf-icon-btn h36btn p15btn s15 light">Скачать инструкцию</a>
              </div>

              <div class="r-main product-card--description-extra-link">
                Полное описание - <a href="" target="_blank">на сайте производителя</a>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<?php $parameters = $model->getParametersCard() ?>
<?php $this->renderPartial('one/_parameters', array('parameters' => $parameters))?>

<div class="wrapper not-mobile">
  <hr />
</div>

<section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="geometry">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <div class="product-card--geometry-text">
        <div class="h3 uppercase normal-m mobile-m0 mobile-toggler--caption">Геометрия</div>
        <div class="text-container mobile-toggler--body">
          <p>
            Под строжайшим секретом, пряча документацию от досужего взгляда, инженеры CUBE
            поведали миру, как им удалось улучшить без того великолепный С:62 SL 29. Разумеется,
            тайна держалась недолго: до первой же велосипедной выставки. Там внимательный взгляд
            мог подивиться новейшему STEREO 140 С:68 SLT 29.
          </p>
          <p>
            Если есть что-то, что может превзойти байк по степени технического совершенства, то
            оно еще на пути к Земле и пока не пересекло границы Солнечной системы. Шутка. Серьезно
            же – смотрите сами. Трансмиссия XTR – понятно, the best of. Тормоза той же группы
            Shimano – без вопросов, попробуйте придумайте что-нибудь круче. Карбоновые шатуны
            Race Face Next SL – это уже чуть интереснее, но тоже понятно любому перфекционисту.
            А вот композитная рама C:68, подвеска Fox нового колесного стандарта Boost и вес меньше
            12 кг – это уже не просто перфекционизм, а перфекционизм в CUBE, и сказать больше
            нечего.
          </p>
          <p>
            Никто не питает надежд, что байк будет продаваться как горячие пирожки морозным утром.
            Не выпекают карбоновых пирожков родом из аэрокосмической техники. Но одним своим
            присутствием в линейке STEREO 140 С:68 SLТ 29 показывает, кто в трейле хозяин.
            И задает вопрос: кому под силу стать хозяином хозяина?
          </p>
        </div>
      </div>

      <div class="product-card--geometry-scheme mobile-toggler--body">
        <div class="product-card--geometry-tabs js-tabs normal-m">
          <div class="tabs-content extended-m text-center">
            <div class="tabs-panel" id="geo-tab-1">
              <img src="/f/images/geo.jpg" alt="" />
            </div>

            <div class="tabs-panel" id="geo-tab-2">
              <img src="/f/images/geo.jpg" alt="" />
            </div>

            <div class="tabs-panel" id="geo-tab-3">
              <img src="/f/images/geo.jpg" alt="" />
            </div>

            <div class="tabs-panel" id="geo-tab-4">
              <img src="/f/images/geo.jpg" alt="" />
            </div>

            <div class="tabs-panel" id="geo-tab-5">
              <img src="/f/images/geo.jpg" alt="" />
            </div>

            <div class="tabs-panel" id="geo-tab-6">
              <img src="/f/images/geo.jpg" alt="" />
            </div>
          </div>

          <ul class="tabs-nav">
            <li><a href="#geo-tab-1">Инфо</a></li>
            <li><a href="#geo-tab-2">S</a></li>
            <li><a href="#geo-tab-3">M</a></li>
            <li><a href="#geo-tab-4">L</a></li>
            <li><a href="#geo-tab-5">XL</a></li>
          </ul>
        </div>

        <div class="text-center">
          <a href="" class="dark-gray">Таблица размеров</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="product-card--section services-section mobile-toggler js-mobile-toggler" id="services">
  <div class="wrapper">
    <div class="group level-1-paddings">
      <div class="product-card--services">
        <div class="h3 uppercase normal-m mobile-m0 mobile-toggler--caption">Услуги сборки и хранения</div>

        <div class="services-container mobile-toggler--body">
          <div class="service">
            <div class="inner">
              <div class="service--caption">
                Хранение<br />
                велосипеда<br />
                &laquo;Семейный тариф&raquo;
              </div>
              <div class="service--price">
                5 месяцев <span>708 руб.</span>
              </div>
              <a href="" class="btn">Подробнее</a>
            </div>
          </div>

          <div class="service">
            <div class="inner">
              <div class="service--caption">
                Хранение<br />
                велосипеда до 31.03
              </div>
              <div class="service--price">
                5 месяцев <span>600 руб.</span>
              </div>
              <a href="" class="btn">Подробнее</a>
            </div>
          </div>

          <div class="service">
            <div class="inner">
              <div class="service--caption">
                Первое<br />
                бесплатное ТО
              </div>
              <div class="service--price">
                <span>0 руб.</span>
              </div>
              <a href="" class="btn">Подробнее</a>
            </div>
          </div>

          <div class="service">
            <div class="inner">
              <div class="service--caption">
                Техническое обслуживание велосипеда Тариф 1
              </div>
              <div class="service--price">
                <span>1 500 руб.</span>
              </div>
              <a href="" class="btn">Подробнее</a>
            </div>
          </div>

          <div class="service">
            <div class="inner">
              <div class="service--caption">
                Техническое обслуживание велосипеда Тариф 2
              </div>
              <div class="service--price">
                <span>3 000 руб.</span>
              </div>
              <a href="" class="btn">Подробнее</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="product-card--section mobile-toggler js-mobile-toggler" id="reviews">
  <div class="wrapper">
    <div class="level-1-paddings">
      <div class="h3 uppercase half-m mobile-m0 mobile-toggler--caption">Обзор GT Aggressor Expert (Hydr) (2015)</div>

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

<div class="wrapper not-mobile">
  <hr />
</div>

<section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="video">
  <div class="wrapper">
    <div class="level-1-paddings">
      <div class="h3 uppercase half-m mobile-m0 mobile-toggler--caption">Видео по теме</div>
    </div>
  </div>

  <div class="mobile-toggler--body">
    <div class="level-1-paddings video-list">
      <div class="group">
        <div class="video">
          <a href="http://www.youtube.com/watch?v=r68MF4jt9AA" class="video--preview-link js-zoom"
            style="background-image: url(https://i.ytimg.com/vi/r68MF4jt9AA/maxresdefault.jpg)"></a>
        </div>
      </div>

      <div class="group">
        <div class="half-width">
          <div class="video">
            <a href="http://www.youtube.com/watch?v=2u9qffGT4QY" class="video--preview-link js-zoom"
              style="background-image: url(https://i.ytimg.com/vi/2u9qffGT4QY/maxresdefault.jpg)"></a>
          </div>
        </div>

        <div class="half-width">
          <div class="video">
            <a href="http://www.youtube.com/watch?v=d_eBTTnx96Q" class="video--preview-link js-zoom"
              style="background-image: url(https://i.ytimg.com/vi/d_eBTTnx96Q/maxresdefault.jpg)"></a>
          </div>
        </div>
      </div>

      <div class="group">
        <div class="half-width">
          <div class="group">
            <div class="third-width">
              <div class="video">
                <a href="http://www.youtube.com/watch?v=g8yJ2TZOank" class="video--preview-link js-zoom"
                  style="background-image: url(https://i.ytimg.com/vi/g8yJ2TZOank/hqdefault.jpg)"></a>
              </div>
            </div>

            <div class="third-width">
              <div class="video">
                <a href="http://www.youtube.com/watch?v=gSROtyg2Smk" class="video--preview-link js-zoom"
                  style="background-image: url(https://i.ytimg.com/vi/gSROtyg2Smk/hqdefault.jpg)"></a>
              </div>
            </div>

            <div class="third-width">
              <div class="video">
                <a href="http://www.youtube.com/watch?v=h9VJKCKaYAk" class="video--preview-link js-zoom"
                  style="background-image: url(https://i.ytimg.com/vi/h9VJKCKaYAk/hqdefault.jpg)"></a>
              </div>
            </div>
          </div>
        </div>

        <div class="half-width">
          <div class="group">
            <div class="third-width">
              <div class="video">
                <a href="http://www.youtube.com/watch?v=UsW2W3zI86c" class="video--preview-link js-zoom"
                  style="background-image: url(https://i.ytimg.com/vi/UsW2W3zI86c/hqdefault.jpg)"></a>
              </div>
            </div>

            <div class="third-width">
              <div class="video">
                <a href="http://www.youtube.com/watch?v=RDHdHYyKDms" class="video--preview-link js-zoom"
                  style="background-image: url(https://i.ytimg.com/vi/RDHdHYyKDms/hqdefault.jpg)"></a>
              </div>
            </div>

            <div class="third-width">
              <div class="video">
                <a href="http://www.youtube.com/watch?v=Q-m0U3HtzMY" class="video--preview-link js-zoom"
                  style="background-image: url(https://i.ytimg.com/vi/Q-m0U3HtzMY/hqdefault.jpg)"></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="product-card--section mobile-toggler js-mobile-toggler collapsed" id="responses">
  <div class="wrapper">
    <div class="level-1-paddings">
      <div class="h3 uppercase half-m mobile-m0 mobile-toggler--caption">Отзывы</div>
    </div>
  </div>

  <div class="mobile-toggler--body">
    <?php //echo Yii::app()->cackle->comments($model);?>
  </div>
</section>

<?php if( $similarDataProvider->totalItemCount > 0 ) { ?>
  <section class="gray-card-section" id="similar">
    <div class="tabs vitrine-tabs js-tabs">
      <ul class="wrapper level-1-paddings tabs-nav">
        <li><a href="#card-other-tab-1"><span>Похожие модели (5)</span></a></li>
        <li><a href="#card-other-tab-2"><span>Сравнить модели (150)</span></a></li>
      </ul>

      <div class="vitrine-tabs-content">
        <div class="wrapper level-1-paddings">
          <div id="card-other-tab-1" class="tabs-panel">
            <?php $this->widget('FListView', array(
              'itemsCssClass' => 'vitrine one-line js-vitrine-swiper',
              'dataProvider' => $similarDataProvider,
              'itemView' => '/product/_product_block',
              'columnsCount' => 5,
              'productDummy' => '<div class="product product-dummy"></div>'
            ));?>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php } ?>

<?php if( $relatedDataProvider->totalItemCount > 0 ) { ?>
  <section class="gray-card-section mobile-toggler js-mobile-toggler" id="accessories">
    <div class="wrapper level-1-paddings">
      <div class="h4 uppercase dark-gray mobile-toggler--caption">Аксессуары</div>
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