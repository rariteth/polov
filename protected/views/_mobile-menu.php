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

  <?php /* ?>
  <div class="mobile-menu--city-container">
    <a class="mobile-menu--city js-header-city" href="#city-popup">Москва</a>
  </div>
  <?php */ ?>

  <ul class="info-menu">
    <li><a href="<?php echo $this->createUrl('info/index', ['url' => 'payment_and_delivery'])?>">Доставка и оплата</a></li>
    <li class="has-dropdown">
      <a>Покупателям</a>
      <ul class="dropdown">
        <?php foreach($this->getMenuBuilder()->getMenu('buyers') as $item) { ?>
          <li><a href="<?php echo $item->getUrl()?>" title=""><?php echo $item->getLabel()?></a></li>
        <?php } ?>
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