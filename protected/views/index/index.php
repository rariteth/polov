<?php
/**
 * @var IndexController $this
 * @var array $_data_
 */
?>

<?php // $this->renderPartial('_rotator', $_data_)?>

<div class="not-mobile index-action-links normal-m">
  <div class="wrapper group">
    <div class="half-width fl">
      <a href=""><img src="/f/images/index-link-1.jpg" alt="" /></a>

      <div class="group">
        <div class="two-thirds-width fl">
          <a href=""><img src="/f/images/index-link-2.jpg" alt="" /></a>
        </div>

        <div class="one-third-width fr">
          <a href=""><img src="/f/images/index-link-3.jpg" alt="" /></a>
        </div>
      </div>
    </div>

    <div class="half-width fr">
      <a href=""><img src="/f/images/index-link-4.jpg" alt="" /></a>

      <div class="group">
        <div class="one-third-width fl">
          <a href=""><img src="/f/images/index-link-5.jpg" alt="" /></a>
        </div>

        <div class="two-thirds-width fr">
          <a href=""><img src="/f/images/index-link-6.jpg" alt="" /></a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="only-mobile index-links">
  <div class="wrapper">
    <div class="index-links-container level-1-paddings">
      <a href=""><span>Велосипеды</span></a>
      <a href=""><span>Фитнес</span></a>
      <a href=""><span>Зимний спорт</span></a>
      <a href=""><span>Активный отдых и туризм</span></a>
      <a href="" class="highlighted"><span>Акции и скидки</span></a>
      <a href="" class="highlighted"><span>Услуги</span></a>
    </div>
  </div>
</div>

<div class="not-mobile wrapper level-1-paddings">
  <div class="h3 uppercase normal-m">Акции и скидки</div>

  <div class="actions-block normal-m">
    <div class="action">
      <div class="action--first-col">
        <a href=""><img src="/f/product/product-1.jpg" alt="" /></a>
        <div class="action--discount">
          13%
          <div class="economy">
            экономия<br />100 000 руб.
          </div>
        </div>
      </div>

      <div class="action--second-col">
        <div class="ll s12 m3">арт. 32323</div>
        <div class="action--name">
          <a href="">Велосипед Schwinn HEAVY DUTI (2014)</a>
        </div>
        <div class="action--description">
          <p>
            Крылья, динамо-втулка и фонари в комплекте
          </p>
          <p>
            Надежное оборудование Shimano
          </p>
          <p>
            Легкая алюминиевая рама
          </p>
        </div>
        <div class="action--price-block">
          <div class="normal-m">
            <span class="old-price">320 500 <span class="currency">руб.</span></span>
            <span class="price">229 500 <span class="currency">руб.</span></span>
          </div>
          <a href="" class="btn gray-btn h33btn p15btn s14 uppercase ll">Подробнее</a>
        </div>
      </div>

      <div class="action--third-col">
        <div class="action--name">
          <a href="">Джерси CUBE Roundneck</a>
        </div>
        <div class="action--bonus-image">
          <a href=""><img src="/f/product/product-2.jpg" alt="" /></a>
        </div>
        <div class="blue uppercase bb s18 text-center">в подарок!</div>
      </div>
    </div>

    <div class="action">
      <div class="action--first-col">
        <a href=""><img src="/f/product/product-3.jpg" alt="" /></a>
        <div class="action--discount">
          13%
          <div class="economy">
            экономия<br />100 000 руб.
          </div>
        </div>
      </div>

      <div class="action--second-col">
        <div class="ll s12 m3">арт. 32323</div>
        <div class="action--name">
          <a href="">Джерси CUBE Jersey Basic Men L/S Teamline</a>
        </div>
        <div class="action--description">
          <p>
            Командная джерси CUBE с длинным рукавом. Три кармана на спине + дополнительный
            карман на «молнии». Основная молния – непрерывная Материал: 90% Полиэстер, 10%
            Эластан
          </p>
        </div>
        <div class="action--price-block">
          <div class="normal-m">
            <span class="old-price">320 500 <span class="currency">руб.</span></span>
            <span class="price">229 500 <span class="currency">руб.</span></span>
          </div>
          <a href="" class="btn gray-btn h33btn p15btn s14 uppercase ll">Подробнее</a>
        </div>
      </div>

      <div class="action--third-col">
        <div class="action--name">
          <a href="">Комплект Mizumi Pit-Stop</a>
        </div>
        <div class="action--bonus-image">
          <a href=""><img src="/f/product/product-4.jpg" alt="" /></a>
        </div>
        <div class="blue uppercase bb s18 text-center">в подарок!</div>
      </div>
    </div>
  </div>

  <div class="nofloat">
    <a href="" class="btn gray-contour-btn h36btn p12btn s20 fr">Все акции и скидки</a>
  </div>
</div>

<?php if($this->beginCache('index/showcase', array('duration' => 0))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<div class="wrapper level-1-paddings normal-m mobile-m0 mobile-toggler js-mobile-toggler">
  <div class="h3 uppercase normal-m mobile-m0 mobile-toggler--caption">Популярные бренды</div>

  <div class="brands-carousel mobile-toggler--body">
    <ul class="js-brands-carousel">
      <li><a href=""><img src="/f/images/brand-1.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-2.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-3.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-4.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-5.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-6.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-1.png" alt="" /></a></li>
      <li><a href=""><img src="/f/images/brand-2.png" alt="" /></a></li>
    </ul>
  </div>
</div>

<div class="double-m mobile-m0">
  <div class="index-description-block">
    <div class="wrapper">
      <div class="inner">
        <?php echo $this->textBlockRegister('Текст на главной')?>
      </div>
    </div>
  </div>
</div>

<div class="mobile-toggler js-mobile-toggler">
  <div class="wrapper level-1-paddings">
    <div class="h3 uppercase normal-m mobile-m0 mobile-toggler--caption">Преимущества Sportiv</div>
  </div>
  <div class="shop-features-block normal-m mobile-m0 mobile-toggler--body">
    <div class="wrapper">
      <div class="inner level-1-paddings">
        <div class="features-container">
          <div class="feature tagline"></div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-1.png" alt="" />
              <div class="feature--caption">Гарантия<br />низких цен</div>
              <div class="feature--text">Скидки и подарки<br />с первой покупки</div>
            </div>
          </div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-2.png" alt="" />
              <div class="feature--caption">Бесплатная<br />доставка<br />велосипедов</div>
              <div class="feature--text">по Москве</div>
            </div>
          </div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-3.png" alt="" />
              <div class="feature--caption">Доставка<br />по всей<br />России</div>
              <div class="feature--text">Крупнейшими перевозчиками</div>
            </div>
          </div>

          <div class="feature">
            <div class="feature--inner">
              <img src="/i/shop-feature-4.png" alt="" />
              <div class="feature--caption">Крупнейший веломагазин<br />в Москве</div>
              <div class="feature--text">600 кв. м. велосипедов!</div>
            </div>
          </div>
        </div>

        <div class="shop-features-text">
          <p>5 звезд на Яндекс.Маркет, тысячи довольных покупателей</p>
          <p>Огромный ассортимент: велосипеды и велотовары на любой вкус и достаток, тренажеры для
          занятий фитнесом дома, товары для зимнего спорта (лыжи, коньки), самокаты для детей и
          взрослых, туристические рюкзаки, палатки и многое другое</p>
          <p>Своя мастерская гарантийного и послегарантийного ремонта</p>
          <p>Спорт магазин SPORTIV − официальный дилер марок CUBE, KROSS, Merida, Scott, GT, Stels,
          Forward, Tunturi, Reebok, Intensor и многих других</p>
          <p>Профессиональные консультации и подбор, вежливые продавцы</p>
          <p>Оплата любым удобным способом, покупки в кредит и рассрочку</p>
          <p>SMS-оповещение о статусе заказа</p>
          <p>Гибкие условия возврата, гарантийное обслуживание, дополнительная гарантия от магазина</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="wrapper level-1-paddings not-mobile double-m mobile-m0">
  <div class="h3 uppercase normal-m">Отзывы</div>

  <div class="responses-container">
    <div class="response">
      <div class="response--caption">
        <div class="response--name">Ян, 29 лет</div>
        <div class="response--slogan">Девиз: &laquo;Бац! Бац! И готово!&raquo;</div>
      </div>
      <div class="response--pic">
        <img src="/f/images/response-1.jpg" alt="" />
      </div>
      <div class="response--content">
        <div class="response--subcap">Достоинства:</div>
        <p>
          Забирал своего коня сам, из магазина. Когда пришел, симпантичная девушка дала мне
          коробку и угостила печеньем, чтобы я не плакал
        </p>
      </div>
      <div class="response--content">
        <div class="response--subcap">Недостатки:</div>
        <p>
          Я почему-то думал, что поеду на велосипеде уже из магазина.
        </p>
        <p>
          Но оказалось, что у моего куба нет педалей в комплекте и я не заказал бесплатную сборку
          и настройку велосипеда.
        </p>
        <p>
          Это было воскресенье, мастер не пришел, потому что думал, что никого не будет :-(
        </p>
      </div>
    </div>

    <div class="response">
      <div class="response--caption">
        <div class="response--name">Иван, 32 года</div>
        <div class="response--slogan">Девиз: &laquo;Тише едешь - толще морда&raquo;</div>
      </div>
      <div class="response--pic">
        <img src="/f/images/response-2.jpg" alt="" />
      </div>
      <div class="response--content">
        <div class="response--subcap">Достоинства:</div>
        <p>
          Забирал своего коня сам, из магазина. Когда пришел, симпантичная девушка дала мне
          коробку и угостила печеньем, чтобы я не плакал
        </p>
      </div>
      <div class="response--content">
        <div class="response--subcap">Недостатки:</div>
        <p>
          Я почему-то думал, что поеду на велосипеде уже из магазина.
        </p>
        <p>
          Но оказалось, что у моего куба нет педалей в комплекте и я не заказал бесплатную сборку
          и настройку велосипеда.
        </p>
        <p>
          Это было воскресенье, мастер не пришел, потому что думал, что никого не будет :-(
        </p>
      </div>
    </div>

    <div class="response">
      <div class="response--caption">
        <div class="response--name">Сергей, 25 лет</div>
        <div class="response--slogan">Девиз: &laquo;Чё?!..&raquo;</div>
      </div>
      <div class="response--pic">
        <img src="/f/images/response-3.jpg" alt="" />
      </div>
      <div class="response--content">
        <div class="response--subcap">Достоинства:</div>
        <p>
          Забирал своего коня сам, из магазина. Когда пришел, симпантичная девушка дала мне
          коробку и угостила печеньем, чтобы я не плакал
        </p>
      </div>
      <div class="response--content">
        <div class="response--subcap">Недостатки:</div>
        <p>
          Я почему-то думал, что поеду на велосипеде уже из магазина.
        </p>
        <p>
          Но оказалось, что у моего куба нет педалей в комплекте и я не заказал бесплатную сборку
          и настройку велосипеда.
        </p>
        <p>
          Это было воскресенье, мастер не пришел, потому что думал, что никого не будет :-(
        </p>
      </div>
    </div>
  </div>
</div>