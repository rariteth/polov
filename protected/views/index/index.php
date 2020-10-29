<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 */
?>


<?php $this->renderPartial('_rotator', ['bannerList' => $bannerList])?>

<section class="shop-features">
  <div class="wrapper">
    <div class="shop-features__list js-mobile-features-slider">
      <div class="item">
        <div class="item__icon">
          <img src="/i/shop-feature-1.svg" alt="">
        </div>
        <div class="item__content">
          <div class="item__caption">
            В&nbsp;гармонии с&nbsp;природой
          </div>
          <div class="item__text">
            Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <img src="/i/shop-feature-2.svg" alt="">
        </div>
        <div class="item__content">
          <div class="item__caption">
            Профессионализм
          </div>
          <div class="item__text">
            Мы&nbsp;помогаем, а&nbsp;не&nbsp;навязываем. Обозначаем преимущества и&nbsp;недостатки товара. Чтобы вы&nbsp;могли сделать осознанный выбор.
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <img src="/i/shop-feature-3.svg" alt="">
        </div>
        <div class="item__content">
          <div class="item__caption">
            Честная продажа
          </div>
          <div class="item__text">
            Говорим всю правду о&nbsp;товаре. Продаем только&nbsp;то, что нужно именно вам.
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <img src="/i/shop-feature-4.svg" alt="">
        </div>
        <div class="item__content">
          <div class="item__caption">
            Доставка по&nbsp;всей России
          </div>
          <div class="item__text">
            По&nbsp;Москве&nbsp;&mdash; бесплатно.<br>
            По&nbsp;РФ&nbsp;&mdash; компенсируем транспортные расходы. Наша цель&nbsp;&mdash; легкая и&nbsp;удобная покупка для всех.
          </div>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <img src="/i/shop-feature-5.svg" alt="">
        </div>
        <div class="item__content">
          <div class="item__caption">
            Выезжаем с&nbsp;образцами
          </div>
          <div class="item__text">
            Вы&nbsp;выбираете товар&nbsp;&mdash; мы&nbsp;привозим вам на&nbsp;дом образцы. Это не&nbsp;обязывает вас к&nbsp;покупке.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="catalogue-groups">
  <div class="wrapper">
    <div class="catalogue-groups__caption caption">Каталог товаров</div>
    <ul class="catalogue-groups__list">
      <li>
        <a class="item" href="">
          <div class="item__image">
            <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/category-1.svg'); ?>
          </div>
          <div class="item__caption">Напольные покрытия</div>
        </a>
      </li>
      <li>
        <a class="item" href="">
          <div class="item__image">
            <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/category-2.svg'); ?>
          </div>
          <div class="item__caption">Стены и потолок</div>
        </a>
      </li>
      <li>
        <a class="item" href="">
          <div class="item__image">
            <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/category-3.svg'); ?>
          </div>
          <div class="item__caption">Обустройство террас</div>
        </a>
      </li>
      <li>
        <a class="item" href="">
          <div class="item__image">
            <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/category-4.svg'); ?>
          </div>
          <div class="item__caption">Сопутствующие товары</div>
        </a>
      </li>
    </ul>
  </div>
</section>

<section class="portfolio-section">
  <div class="wrapper">
    <div class="portfolio-section__caption caption">Готовые решения для&nbsp;дома</div>
    <div class="portfolio-section__slider-container">
      <div class="portfolio-section__slider js-slideshow">
        <a class="item" href="">
          <div class="item__bg not-small-mobile" style="background-image: url(/f/portfolio-1.jpg)"></div>
          <div class="item__bg only-small-mobile" style="background-image: url(/f/portfolio-1-m.jpg)"></div>
        </a>
        <a class="item" href="">
          <div class="item__bg not-small-mobile" style="background-image: url(/f/portfolio-1.jpg)"></div>
          <div class="item__bg only-small-mobile" style="background-image: url(/f/portfolio-1-m.jpg)"></div>
        </a>
      </div>
      <div class="portfolio-section__slider-controls js-slider-controls"></div>
    </div>
  </div>
</section>

<section class="services-section">
  <div class="wrapper">
    <div class="services-section__caption caption">Наши услуги</div>
    <div class="services-list">
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-1.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Вызвать укладчика</div>
          <div class="item__price">от 1999 руб.</div>
          <a class="item__more-button" href="">Подробнее</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-2.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Вызвать менеджера</div>
          <div class="item__price">Показ образцов</div>
          <a class="item__more-button" href="">Подробнее</a>
        </div>
      </div>
      <div class="item">
        <div class="item__icon">
          <?php echo file_get_contents(dirname(__DIR__, 3) . '/i/service-3.svg'); ?>
        </div>
        <div class="item__content">
          <div class="item__caption">Услуги дизайнера</div>
          <div class="item__price">от 1000 руб.</div>
          <a class="item__more-button" href="">Подробнее</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<section class="vitrine-tabs-section">
  <div class="wrapper">
    <div class="tabs tabs--default tabs--big tabs--handheld-list js-tabs">

      <ul class="tabs-nav">
        <li><a href="#vitrine-1">Товары со скидкой</a></li>
        <li><a href="#vitrine-2">Популярное</a></li>
        <li><a href="#vitrine-3">Новинки</a></li>
      </ul>

      <div class="tabs-content">

        <div class="tabs-panel" id="vitrine-1">

          <div class="tabs-handheld-header">
            <div class="tabs-handheld-caption">Товары со скидкой</div>
            <a class="vitrine-more" href="">Смотреть все <i class="icon"></i></a>
          </div>

          <div class="vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider">

            <?php for ($i = 0; $i < 8; $i++) {?>
              <div class="product">
                <a class="product__image" href="">
                  <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
                </a>
                <div class="product__icons action-icons">
                  <?php if ($i == 0) {?>
                    <div class="item item--gift"></div>
                    <div class="item item--samples"></div>
                    <div class="item item--spc"></div>
                  <?php } else if ($i == 1) {?>
                    <div class="item item--floor"></div>
                    <div class="item item--plinth"></div>
                  <?php } else if ($i == 2) {?>
                    <div class="item item--discount">-5%</div>
                    <div class="item item--spc"></div>
                  <?php } ?>
                </div>
                <div class="product__name">
                  <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
                </div>
                <div class="product__description">
                  122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
                </div>
                <div class="product__footer">
                  <div class="product__price">
                    <div class="old-price">2 999 руб.</div>
                    <div class="price">1 999 руб.</div>
                  </div>
                  <div class="product__unit">
                    /м&sup2;
                  </div>
                  <a class="product__buy-button" href="">Купить</a>
                </div>
                <div class="product__actions">
                  <a class="item item--favorite" href=""></a>
                  <a class="item item--compare" href=""></a>
                  <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
                </div>
              </div>
            <?php } ?>

          </div>

          <a class="vitrine-more only-desktop" href="">Смотреть все <i class="icon"></i></a>

        </div>

        <div class="tabs-panel" id="vitrine-2">

          <div class="tabs-handheld-header">
            <div class="tabs-handheld-caption">Популярное</div>
            <a class="vitrine-more" href="">Смотреть все <i class="icon"></i></a>
          </div>

          <div class="vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider">

            <?php for ($i = 0; $i < 4; $i++) {?>
              <div class="product">
                <a class="product__image" href="">
                  <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
                </a>
                <div class="product__icons action-icons">
                  <?php if ($i == 0) {?>
                    <div class="item item--gift"></div>
                    <div class="item item--samples"></div>
                    <div class="item item--spc"></div>
                  <?php } else if ($i == 1) {?>
                    <div class="item item--floor"></div>
                    <div class="item item--plinth"></div>
                  <?php } else if ($i == 2) {?>
                    <div class="item item--discount">-5%</div>
                    <div class="item item--spc"></div>
                  <?php } ?>
                </div>
                <div class="product__name">
                  <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
                </div>
                <div class="product__description">
                  122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
                </div>
                <div class="product__footer">
                  <div class="product__price">
                    <div class="old-price">2 999 руб.</div>
                    <div class="price">1 999 руб.</div>
                  </div>
                  <div class="product__unit">
                    /м&sup2;
                  </div>
                  <a class="product__buy-button" href="">Купить</a>
                </div>
                <div class="product__actions">
                  <a class="item item--favorite" href=""></a>
                  <a class="item item--compare" href=""></a>
                  <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
                </div>
              </div>
            <?php } ?>

          </div>

        </div>

        <div class="tabs-panel" id="vitrine-3">

          <div class="tabs-handheld-header">
            <div class="tabs-handheld-caption">Новинки</div>
            <a class="vitrine-more" href="">Смотреть все <i class="icon"></i></a>
          </div>

          <div class="vitrine vitrine--two-lines vitrine--handheld-scroll js-mobile-vitrine-slider">

            <?php for ($i = 4; $i < 8; $i++) {?>
              <div class="product">
                <a class="product__image" href="">
                  <img src="/f/product-<?php echo ($i % 4 + 1)?>.jpg" alt="">
                </a>
                <div class="product__icons action-icons">
                  <?php if ($i == 0) {?>
                    <div class="item item--gift"></div>
                    <div class="item item--samples"></div>
                    <div class="item item--spc"></div>
                  <?php } else if ($i == 1) {?>
                    <div class="item item--floor"></div>
                    <div class="item item--plinth"></div>
                  <?php } else if ($i == 2) {?>
                    <div class="item item--discount">-5%</div>
                    <div class="item item--spc"></div>
                  <?php } ?>
                </div>
                <div class="product__name">
                  <a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a>
                </div>
                <div class="product__description">
                  122x12, (400-1200)мм, Мербау, Однополосный, Лак, Смешанная, 122x12, (400-1200)мм, Мербау,
                </div>
                <div class="product__footer">
                  <div class="product__price">
                    <div class="old-price">2 999 руб.</div>
                    <div class="price">1 999 руб.</div>
                  </div>
                  <div class="product__unit">
                    /м&sup2;
                  </div>
                  <a class="product__buy-button" href="">Купить</a>
                </div>
                <div class="product__actions">
                  <a class="item item--favorite" href=""></a>
                  <a class="item item--compare" href=""></a>
                  <a class="item item--zoom" href="/f/product-<?php echo (($i + 1) % 4)?>.jpg" data-fancybox></a>
                </div>
              </div>
            <?php } ?>

          </div>

        </div>

      </div>
    </div>
  </div>
</section>

<section class="about-company">
  <div class="wrapper">
    <div class="about-company__caption hero-caption">
      ПоловЪ.<br>
      Магазин напольных покрытий
    </div>
    <div class="about-company__text text-container">
      <?php echo $this->textBlockRegister('Текст О компании на главной', 'Текст о компании')?>
    </div>
    <a class="about-company__more-link" href="">Подробнее</a>
  </div>
</section>

<section class="reviews-section">
  <div class="wrapper">
    <div class="reviews-section__header">
      <div class="caption">Отзывы о нас</div>
      <a class="reviews-section__more-link" href="">Смотреть все <i class="icon"></i></a>
    </div>
    <div class="reviews-list reviews-list--handheld-scroll js-mobile-reviews-slider">
      <div class="item">
        <div class="item__header">
          <div class="item__name">Максим К</div>
          <div class="item__date">02.02.2020</div>
        </div>
        <div class="item__body text-container">
          <p>
            Спасибо за&nbsp;быструю доставку и&nbsp;качественное обслуживание! Материал привезли в&nbsp;целости, коробок даже царапанных не&nbsp;было.
          </p>
          <p>
            Альпайн Флор&nbsp;&mdash; очень качественный и&nbsp;красивый материал. У&nbsp;многих знакомых лежит и&nbsp;все довольны
          </p>
        </div>
      </div>
      <div class="item">
        <div class="item__header">
          <div class="item__name">Максим К</div>
          <div class="item__date">02.02.2020</div>
        </div>
        <div class="item__body text-container">
          <p>
            Спасибо за&nbsp;быструю доставку и&nbsp;качественное обслуживание! Материал привезли в&nbsp;целости, коробок даже царапанных не&nbsp;было.
          </p>
          <p>
            Альпайн Флор&nbsp;&mdash; очень качественный и&nbsp;красивый материал. У&nbsp;многих знакомых лежит и&nbsp;все довольны
          </p>
        </div>
      </div>
      <div class="item">
        <div class="item__header">
          <div class="item__name">Максим К</div>
          <div class="item__date">02.02.2020</div>
        </div>
        <div class="item__body text-container">
          <p>
            Спасибо за&nbsp;быструю доставку и&nbsp;качественное обслуживание! Материал привезли в&nbsp;целости, коробок даже царапанных не&nbsp;было.
          </p>
          <p>
            Альпайн Флор&nbsp;&mdash; очень качественный и&nbsp;красивый материал. У&nbsp;многих знакомых лежит и&nbsp;все довольны
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="news-section">
  <div class="wrapper">
    <div class="tabs tabs--default tabs--big tabs--compact tabs--handheld-list js-tabs">

      <ul class="tabs-nav">
        <li><a href="#news">Новости</a></li>
        <li><a href="#articles">Статьи</a></li>
      </ul>

      <div class="tabs-content">

        <div class="tabs-panel" id="news">
          <div class="tabs-handheld-header">
            <div class="tabs-handheld-caption">Новости</div>
            <a class="vitrine-more" href="">Смотреть все <i class="icon"></i></a>
          </div>
          <div class="news-list news-list--scroll js-mobile-news-slider">
            <div class="item">
              <a class="item__image" href="">
                <img src="/f/news-1.jpg" alt="">
              </a>
              <div class="item__content">
                <div class="item__date">02.02.2020</div>
                <div class="item__name">
                  <a href="">
                    Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                  </a>
                </div>
                <div class="item__text">
                  <p>
                    Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                  </p>
                </div>
              </div>
            </div>
            <div class="item">
              <a class="item__image" href="">
                <img src="/f/news-2.jpg" alt="">
              </a>
              <div class="item__content">
                <div class="item__date">02.02.2020</div>
                <div class="item__name">
                  <a href="">
                    Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                  </a>
                </div>
                <div class="item__text">
                  <p>
                    Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                  </p>
                </div>
              </div>
            </div>
            <div class="item">
              <a class="item__image" href="">
                <img src="/f/news-3.jpg" alt="">
              </a>
              <div class="item__content">
                <div class="item__date">02.02.2020</div>
                <div class="item__name">
                  <a href="">
                    Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                  </a>
                </div>
                <div class="item__text">
                  <p>
                    Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                  </p>
                </div>
              </div>
            </div>
            <div class="item">
              <a class="item__image" href="">
                <img src="/f/news-4.jpg" alt="">
              </a>
              <div class="item__content">
                <div class="item__date">02.02.2020</div>
                <div class="item__name">
                  <a href="">
                    Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                  </a>
                </div>
                <div class="item__text">
                  <p>
                    Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                  </p>
                </div>
              </div>
            </div>
          </div>
          <a class="news-list__more-link only-desktop" href="">Смотреть все <i class="icon"></i></a>
        </div>

        <div class="tabs-panel" id="articles">
          <div class="tabs-handheld-header">
            <div class="tabs-handheld-caption">Статьи</div>
            <a class="vitrine-more" href="">Смотреть все <i class="icon"></i></a>
          </div>
          <div class="news-list news-list--scroll js-mobile-news-slider">
            <div class="item">
              <a class="item__image" href="">
                <img src="/f/news-2.jpg" alt="">
              </a>
              <div class="item__content">
                <div class="item__date">02.02.2020</div>
                <div class="item__name">
                  <a href="">
                    Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                  </a>
                </div>
                <div class="item__text">
                  <p>
                    Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                  </p>
                </div>
              </div>
            </div>
            <div class="item">
              <a class="item__image" href="">
                <img src="/f/news-4.jpg" alt="">
              </a>
              <div class="item__content">
                <div class="item__date">02.02.2020</div>
                <div class="item__name">
                  <a href="">
                    Новинка! Замковая LVT плитка Moduleo LayRed с&nbsp;подложкой!
                  </a>
                </div>
                <div class="item__text">
                  <p>
                    Мы&nbsp;предлагаем безопасные и&nbsp;экологичные продукты, которые прослужат вам долго.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<section class="subscribe-section">
  <div class="wrapper">
    <div class="subscribe-section__caption hero-caption">Будь первым</div>
    <div class="subscribe-section__text">
      <p>
        Подпишись и&nbsp;получай важную информацию о&nbsp;новинках, скидках, акциях первым! Никакого спама, обещаем.
      </p>
    </div>
    <form class="subscribe-form" action="/" method="post">
      <input class="inp" type="email" placeholder="E-mail">
      <button class="btn" type="submit"><i class="icon"></i></button>
    </form>
  </div>
</section>


<?php // Критические стили для текущей страницы ?>
<?php Yii::app()->css->head('homepage-critical.css')?>

<?php // Критические стили для общих блоков, используемые на текущей странице как некритические ?>
<?php echo Yii::app()->css->link('vitrine-critical.css')?>
<?php echo Yii::app()->css->link('reviews-critical.css')?>
<?php echo Yii::app()->css->link('news-critical.css')?>
