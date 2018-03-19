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

      <a class="header--link" href="<?php echo $this->createUrl('info/index', ['url' => 'payment_and_delivery'])?>">Доставка и оплата</a>

      <div class="header--link-with-dropdown">
        <a class="header--link">Покупателям</a>
          <ul class="dropdown">
            <?php foreach($this->getMenuBuilder()->getMenu('buyers') as $item) { ?>
              <li><a href="<?php echo $item->getUrl()?>" title=""><?php echo $item->getLabel()?></a></li>
            <?php } ?>
          </ul>
      </div>

      <?php /* ?>
      <a class="header--city js-header-city" href="#city-popup">Москва</a>
      <?php */ ?>

      <?php /*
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
      */?>
    </div>

    <?php $this->renderPartial('/_menu', $_data_);?>

    <div class="header--line header--line_3">
      <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="header--search">
        <?php
          $this->widget('SearchWidget', array(
            'value' => $this->id === 'search' && isset($this->query) ? $this->query : '',
            'inputOptions' => array(
              'class' => 'inp',
              'placeholder' => 'поиск по каталогу / у нас более 20 000 тысяч товаров',
            )
          ));
        ?>
        <input class="btn" type="submit" value="Найти">
      </form>

      <?php /*
      <a class="header--favorites" href="">Избранное</a>
      */ ?>

      <?php /*
      <a class="header--favorites is-filled" href=""><span class="header--favorites-counter">10</span>Избранное</a>
      */ ?>

      <?php $this->renderPartial('/_basket_header');?>
    </div>
  </div>
</header>

<?php $this->renderPartial('/_mobile-menu');?>