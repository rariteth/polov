<?php
/**
 * @var FController $this
 */
?>

<header class="header row row_equal-heights">
  <button class="header--mobile-menu-trigger js-toggle-mobile-menu"><div class="bars"></div></button>

  <div class="column column_2 header--logo-column">
    <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
      Про Уют
    </a>
    <div class="header--slogan">профессиональный подход<br> к созданию уюта</div>
  </div>
  <div class="column column_8 column_xl-10">
    <div class="header--line header--line_1">
      <a href="#callback-popup" class="header--callback-link js-overlay">Обратный<br> звонок</a>

      <?php if( ViewHelper::contact() ) {?>
        <div class="header--phones">
          <?php foreach(ViewHelper::phones() as $phone) {?>
            <div class="item">
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.' '.$phone->description;?>
              </a>
            </div>
          <?php }?>
        </div>

        <div class="header--worktime">
          <?php if( $workTime = ViewHelper::contact()->notice ) {?>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      <?php }?>

      <a class="header--link" href="">Доставка и оплата</a>

      <div class="header--link-with-dropdown">
        <a class="header--link" href="">Покупателям</a>
        <ul class="dropdown">
          <li><a href="">Пункт 1</a></li>
          <li><a href="">Пункт 2</a></li>
          <li><a href="">Пункт 3</a></li>
        </ul>
      </div>

      <a class="header--city js-header-city" href="#city-popup">Новокузнецк</a>

      <div class="city-confirm-popup" id="city-confirm-popup">
        <div class="city-confirm-popup--text">
          Информация о доставке<br>
          будет отображаться для региона
        </div>
        <div class="city-confirm-popup--city">
          г. Новокузнецк
        </div>
        <div class="city-confirm-popup--controls">
          <button class="city-confirm-popup--accept-button js-save-city">Все верно</button>
          <button class="city-confirm-popup--change-button js-change-city">Выбрать другой</button>
        </div>
      </div>

      <div class="popup city-popup" id="city-popup">
        <button class="popup--close js-close-popup"></button>
        <div class="city-popup--caption">Укажите ваш город</div>
        <form class="city-popup--form" action="/" method="post">
          <input class="inp" type="text" placeholder="Доставляем по всей России, начните набирать свой город" />
          <input class="btn" type="submit" value="Сохранить" />
        </form>
        <div class="city-popup--cities-list js-cities-list">
          <div class="item js-apply-city">Москва</div>
          <div class="item js-apply-city">Санкт-Петербург</div>
          <div class="item js-apply-city">Екатеринбург</div>
          <div class="item js-apply-city">Казань</div>
          <div class="item js-apply-city">Краснодар</div>
          <div class="item js-apply-city">Красноярск</div>
          <div class="item js-apply-city">Нижний Новгород</div>
          <div class="item js-apply-city">Новосибирск</div>
          <div class="item js-apply-city">Пермь</div>
          <div class="item js-apply-city">Ростов-на-Дону</div>
          <div class="item js-apply-city">Уфа</div>
          <div class="item js-apply-city">Челябинск</div>
        </div>
      </div>
    </div>

    <div class="header--line header--line_2">
      <nav class="header--menu js-menu js-header-menu">
        <?php // ViewHelper::menu($this->getMenuBuilder()->getMenu('top'))?>
        <ul>
          <li class="has-dropdown">
            <a href="">Товары для дачи</a>
            <ul class="dropdown dropdown_first-level">
              <li class="has-dropdown js-first-level-anchor">
                <a href="">Садовая мебель</a>
                <ul class="dropdown dropdown_second-level">
                  <li><a href="">Садовые качели</a></li>
                  <li><a href="">Лежаки и шезлонги для дачи</a></li>
                  <li><a href="">Скамейки садовые</a></li>
                  <li><a href="">Гамаки для дачи</a></li>
                  <li><a href="">Зонты от солнца</a></li>
                  <li><a href="">Тенты и шатры для дачи</a></li>
                  <li><a href="">Подвесные кресла</a></li>
                  <li><a href="">Комплекты садовой мебели</a></li>
                  <li><a href="">Садовые стулья и кресла</a></li>
                  <li><a href="">Диваны садовые</a></li>
                  <li><a href="">Столы садовые</a></li>
                </ul>
              </li>
              <li class="has-dropdown js-first-level-anchor">
                <a href="">Отдых и пикник</a>
                <ul class="dropdown dropdown_second-level">
                  <li><a href="">Мангалы для дачи</a></li>
                  <li><a href="">Дровницы</a></li>
                  <li><a href="">Шампуры</a></li>
                  <li><a href="">Грили и барбекю</a></li>
                  <li><a href="">Коптильни</a></li>
                  <li><a href="">Решетки для гриля и барбекю</a></li>
                  <li><a href="">Вертела</a></li>
                  <li><a href="">Противни</a></li>
                  <li><a href="">Очаги для костра</a></li>
                  <li><a href="">Аксессуары для грилей и мангалов</a></li>
                  <li><a href="">Наборы для пикника</a></li>
                  <li><a href="">Печи для казанов</a></li>
                  <li><a href="">Тандыры</a></li>
                </ul>
              </li>
              <li class="has-dropdown js-first-level-anchor">
                <a href="">Садовый инвентарь</a>
                <ul class="dropdown dropdown_second-level">
                  <li><a href="">Тележки и тачки для дачи</a></li>
                  <li><a href="">Компостеры для дачи</a></li>
                  <li><a href="">Лопаты</a></li>
                  <li><a href="">Грабли</a></li>
                  <li><a href="">Вилы</a></li>
                  <li><a href="">Канистры</a></li>
                  <li><a href="">Наборы садовых инструментов</a></li>
                </ul>
              </li>
              <li class="has-dropdown js-first-level-anchor">
                <a href="">Садовый декор</a>
                <ul class="dropdown dropdown_second-level">
                  <li><a href="">Флюгеры</a></li>
                  <li><a href="">Садовые ограждения</a></li>
                  <li><a href="">Садовые фигуры из полистоуна</a></li>
                  <li><a href="">Декоративные фонтаны для сада</a></li>
                </ul>
              </li>
            </ul>
          </li>
          <li><a href="">Хозтовары</a></li>
          <li><a href="">Посуда</a></li>
          <li><a href="">Текстиль</a></li>
          <li><a href="">Интерьер</a></li>
          <li><a href="">Скидки</a></li>
          <li><a href="">Бренды</a></li>
        </ul>
      </nav>
    </div>

    <div class="header--line header--line_3">
      <form action="/search/" method="get" class="header--search">
        <?php
          /*$this->widget('SearchWidget', array(
            'htmlOptions' => array(
              'class' => 'inp',
              'placeholder' => 'поиск по каталогу / у нас более 20 000 тысяч товаров'
            )
          ));*/
        ?>
        <input class="btn" type="submit" value="Найти">
      </form>

      <a class="header--favorites" href="">Избранное</a>

      <?php /*
      <a class="header--favorites is-filled" href=""><span class="header--favorites-counter">10</span>Избранное</a>
      */ ?>

      <?php $this->renderPartial('/_basket_header');?>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobile-menu">
  <ul class="menu js-menu">
    <li class="has-dropdown">
      <a href="">Товары для дачи</a>
      <ul class="dropdown dropdown_first-level">
        <li class="has-dropdown js-first-level-anchor">
          <a href="">Садовая мебель</a>
          <ul class="dropdown dropdown_second-level">
            <li><a href="">Садовые качели</a></li>
            <li><a href="">Лежаки и шезлонги для дачи</a></li>
            <li><a href="">Скамейки садовые</a></li>
            <li><a href="">Гамаки для дачи</a></li>
            <li><a href="">Зонты от солнца</a></li>
            <li><a href="">Тенты и шатры для дачи</a></li>
            <li><a href="">Подвесные кресла</a></li>
            <li><a href="">Комплекты садовой мебели</a></li>
            <li><a href="">Садовые стулья и кресла</a></li>
            <li><a href="">Диваны садовые</a></li>
            <li><a href="">Столы садовые</a></li>
          </ul>
        </li>
        <li class="has-dropdown js-first-level-anchor">
          <a href="">Отдых и пикник</a>
          <ul class="dropdown dropdown_second-level">
            <li><a href="">Мангалы для дачи</a></li>
            <li><a href="">Дровницы</a></li>
            <li><a href="">Шампуры</a></li>
            <li><a href="">Грили и барбекю</a></li>
            <li><a href="">Коптильни</a></li>
            <li><a href="">Решетки для гриля и барбекю</a></li>
            <li><a href="">Вертела</a></li>
            <li><a href="">Противни</a></li>
            <li><a href="">Очаги для костра</a></li>
            <li><a href="">Аксессуары для грилей и мангалов</a></li>
            <li><a href="">Наборы для пикника</a></li>
            <li><a href="">Печи для казанов</a></li>
            <li><a href="">Тандыры</a></li>
          </ul>
        </li>
        <li class="has-dropdown js-first-level-anchor">
          <a href="">Садовый инвентарь</a>
          <ul class="dropdown dropdown_second-level">
            <li><a href="">Тележки и тачки для дачи</a></li>
            <li><a href="">Компостеры для дачи</a></li>
            <li><a href="">Лопаты</a></li>
            <li><a href="">Грабли</a></li>
            <li><a href="">Вилы</a></li>
            <li><a href="">Канистры</a></li>
            <li><a href="">Наборы садовых инструментов</a></li>
          </ul>
        </li>
        <li class="has-dropdown js-first-level-anchor">
          <a href="">Садовый декор</a>
          <ul class="dropdown dropdown_second-level">
            <li><a href="">Флюгеры</a></li>
            <li><a href="">Садовые ограждения</a></li>
            <li><a href="">Садовые фигуры из полистоуна</a></li>
            <li><a href="">Декоративные фонтаны для сада</a></li>
          </ul>
        </li>
      </ul>
    </li>
    <li><a href="">Хозтовары</a></li>
    <li><a href="">Посуда</a></li>
    <li><a href="">Текстиль</a></li>
    <li><a href="">Интерьер</a></li>
    <li><a href="">Скидки</a></li>
    <li><a href="">Бренды</a></li>
  </ul>

  <div class="mobile-menu--city-container">
    <a class="mobile-menu--city js-header-city" href="#city-popup">Новокузнецк</a>
  </div>

  <ul class="info-menu">
    <li><a href="">Доставка и оплата</a></li>
    <li class="has-dropdown">
      <a href="">Покупателям</a>
      <ul class="dropdown">
        <li><a href="">Пункт 1</a></li>
        <li><a href="">Пункт 2</a></li>
        <li><a href="">Пункт 3</a></li>
      </ul>
    </li>
  </ul>

  <footer class="mobile-menu--footer">
    <?php if( ViewHelper::contact() ) {?>
      <div class="mobile-menu--phones">
        <?php foreach(ViewHelper::phones() as $phone) {?>
          <div class="item">
            <a href="tel:<?php echo $phone->getClearPhone();?>">
              <?php echo $phone->value.' '.$phone->description;?>
            </a>
          </div>
        <?php }?>
      </div>

      <div class="mobile-menu--worktime">
        <?php if( $workTime = ViewHelper::contact()->notice ) {?>
          <?php echo $workTime;?>
        <?php }?>
      </div>
    <?php }?>
  </footer>
</div>
