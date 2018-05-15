<?php
/**
 * @var IndexController $this
 * @var array $_data_
 * @var ProductCategory[] $popularCategories
 * @var BannerList $bannerList
 */
?>


<?php $this->renderPartial('_rotator', ['banners' => $bannerList])?>

<section class="about-company">
  <div class="about-company--content">
    <div class="about-company--caption">
      Oboi-ma &mdash; лучший шоурум обоев Москвы, открыт 7 дней в неделю
    </div>
    <ul class="about-company--features">
      <li class="item">2 000 коллекций и профессиональные менеджеры к вашим услугам!</li>
      <li class="item">Располагаемся рядом с&nbsp;метро Бауманская<br> (10 минут пешком)</li>
      <li class="item">Всегда есть скидки %, рассрочка, а также кофе, чай, шоколад, Wi-Fi</li>
      <li class="item">Комната отдыха для&nbsp;клиентов с&nbsp;детьми и&nbsp;уставшими выбирать обои</li>
      <li class="item">Парковка для клиентов на&nbsp;авто, поднимем шлагбаум по&nbsp;звонку</li>
      <li class="item">Подберём то, что&nbsp;нужно именно Вам!</li>
    </ul>
    <?php // echo $this->textBlockRegister('Текст после ротатора на главной')?>
  </div>
</section>

<section class="company-features">
  <div class="company-features--caption"><span>Наши преимущества</span></div>
  <div class="wrapper">
    <ul class="company-features--list">
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-1.svg" alt="" />
        </div>
        <div class="item--text">
          14 лет опыта, огромный ассортимент и&nbsp;отлаженная логистика
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-2.svg" alt="" />
        </div>
        <div class="item--text">
          Оперативное sms и&nbsp;e-mail информирование на&nbsp;всех этапах
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-3.svg" alt="" />
        </div>
        <div class="item--text">
          Быстрая доставка по&nbsp;Москве и&nbsp;всей России
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-4.svg" alt="" />
        </div>
        <div class="item--text">
          Предоставляем контакты профессиональных бригад по&nbsp;поклейке обоев
        </div>
      </li>
      <li class="item">
        <div class="item--pic">
          <img src="/i/company-feature-5.svg" alt="" />
        </div>
        <div class="item--text">
          Вопросы возможного заводского брака решаем в&nbsp;пользу клиентов
        </div>
      </li>
    </ul>
    <?php // echo $this->textBlockRegister('Наши преимущества')?>
  </div>
</section>

<section class="popular-categories">
  <div class="popular-categories--caption"><span>Популярные категории</span></div>

  <div class="wrapper">
    <div class="popular-categories--list js-categories-layout">
      <a class="item item_1 item_big" href="">
        <img class="item--image" src="/i/cat-1.jpg" alt="" />
        <div class="item--name">
          Обои для&nbsp;детской
        </div>
      </a>
      <a class="item item_2" href="">
        <img class="item--image" src="/i/cat-2.jpg" alt="" />
        <div class="item--name item--name_smallfont">
          Панно и&nbsp;фотообои
        </div>
      </a>
      <a class="item item_3" href="">
        <img class="item--image" src="/i/cat-3.jpg" alt="" />
        <div class="item--name item--name_smallfont">
          Текстильные обои
        </div>
      </a>
      <a class="item item_4" href="">
        <img class="item--image" src="/i/cat-4.jpg" alt="" />
        <div class="item--name">
          Обои для&nbsp;спальни
        </div>
      </a>
      <a class="item item_5" href="">
        <img class="item--image" src="/i/cat-5.jpg" alt="" />
        <div class="item--name">
          Фрески
        </div>
      </a>
      <a class="item item_6" href="">
        <img class="item--image" src="/i/cat-6.jpg" alt="" />
        <div class="item--name">
          Недорогие обои
        </div>
      </a>
    </div>
  </div>
</section>

<?php if($this->beginCache('index/showcase', array('duration' => 300))) { ?>
  <?php $this->renderPartial('_showcase', array('showcase' => $this->getShowCase())); ?>
<?php $this->endCache(); } ?>

<section class="brands-section">
  <div class="brands-section--caption"><span>Популярные фабрики</span></div>
  <div class="wrapper">
    <div class="brands-list">
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
      <a class="item" href="">
        <img src="/f/images/brand-1.png" alt="" />
      </a>
    </div>

    <div class="text-center">
      <a class="brands-section--more-link" href="">Все бренды</a>
    </div>
  </div>
</section>

<section class="designers-section">
  <div class="designers-section--content">
    <div class="designers-section--caption">Архитекторы и дизайнеры выбирают Oboi-ma</div>
    <ul class="designers-section--features">
      <li>В шоурум собраны все востребованные коллекции обоев и самые популярные новинки года</li>
      <li>Каталоги обоев можно взять на примерку домой или на объект</li>
      <li>Отдельное помещение для возможности общения дизайнера с клиентом</li>
      <li>Предлагаем партнерскую программу для дизайнеров и архитекторов</li>
    </ul>
    <?php // echo $this->textBlockRegister('Архитекторы и дизайнеры выбирают Oboi-ma')?>
  </div>
</section>
