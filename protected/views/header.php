<?php
/**
 * @var FController $this
 * @var $_data_
 */
?>

<header class="header">
  <div class="wrapper wide">
    <div class="header--inner">

      <a href="#mobile-menu" class="header--menu-link not-desktop js-toggle-menu"><span class="bars"></span></a>

      <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
        KupimVamVino
      </a>

      <div class="header--col">
        <?php if( ViewHelper::contact() ) {?>

          <div class="header--row">
            <div class="header--phones">
              <?php foreach(ViewHelper::phones() as $phone) {?>
                <a href="tel:<?php echo $phone->getClearPhone();?>" class="js-mobile-phone">
                  <?php echo $phone->value.' '.$phone->description;?>
                </a>
              <?php }?>
              <div class="popup mobile-phones-popup" id="mobile-phones">
                <?php foreach(ViewHelper::phones() as $phone) {?>
                  <a href="tel:<?php echo $phone->getClearPhone();?>" class="phone-item js-mobile-phone">
                    <?php echo $phone->value.' '.$phone->description;?>
                  </a>
                <?php }?>
                <div class="mobile-phones-popup--button">
                  <a href="#callback-popup" class="js-overlay js-mobile-callback-link callback-link">Перезвонить мне</a>
                </div>
              </div>
            </div>
          </div>

          <div class="header--row only-desktop">
            <div class="header--worktime">
              <?php if( $workTime = ViewHelper::contact()->notice ) {?>
                <?php echo $workTime;?>
              <?php }?>
            </div>
          </div>

        <?php }?>
      </div>

      <div class="header--col search-col">

        <div class="header--row flex-group justify header--address-row">
          <a href="#callback-popup" class="header--callback-link js-overlay">Обратный звонок</a>
          <a href="" class="header--contact-link">Адреса магазинов</a>
        </div>

        <form action="/search/" method="get" class="header--row header--search">
          <?php
            $this->widget('SearchWidget', array(
              'inputOptions' => array(
                'class' => 'inp',
                'placeholder' => 'Я ищу...'
              )
            ));
          ?>
          <input type="submit" value="Найти">
        </form>

      </div>

      <div class="header--col only-desktop">
        <div class="header--row">
          <a href="" class="header--blog-link">Блог</a>
        </div>
        <div class="header--row">&nbsp;</div>
      </div>

      <div class="header--col only-desktop">
        <div class="header--row">
          <a href="" class="header--howto-link">Как купить?</a>
        </div>
        <div class="header--row">&nbsp;</div>
      </div>

      <div class="header--col not-mobile">
        <div class="header--row only-desktop">
          <a href="" class="header--clients-link">Покупателям</a>
        </div>

        <div class="header--row">
          <?php if( Yii::app()->user->isGuest ) { ?>
            <a href="#login-popup" class="header--profile-link js-overlay">
              Личный кабинет
            </a>
          <?php } else { ?>
            <a href="<?php echo $this->createUrl('user/data'); ?>" class="header--profile-link">
              Личный кабинет
            </a>
          <?php }?>
        </div>
      </div>

      <div class="header--col">
        <div class="header--row not-mobile">
          <?php $this->renderPartial('/_favorite_header');?>
        </div>

        <div class="header--row">
          <?php $this->renderPartial('/_basket_header');?>
        </div>
      </div>

    </div>
  </div>

  <?php $this->renderPartial('/_top_menu', $_data_);?>

  <div class="mobile-menu not-desktop" id="mobile-menu">
    <div class="mobile-menu--close js-toggle-menu"></div>
    <div class="catalogue-menu js-menu">
      <ul>
        <li class="has-dropdown">
          <a href="">Вино <span class="toggler"></span></a>
          <ul class="dropdown">
            <li>
              <span>Цвет</span>
              <ul>
                <li><a href="">Красное</a></li>
                <li><a href="">Розовое</a></li>
                <li><a href="">Белое</a></li>
              </ul>
            </li>
            <li>
              <span>Содержание сахара</span>
              <ul>
                <li><a href="">Сухое</a></li>
                <li><a href="">Полусухое</a></li>
                <li><a href="">Полусладкое</a></li>
                <li><a href="">Сладкое</a></li>
              </ul>
            </li>
            <li>
              <span>Цена <a href="">Указать точно</a></span>
              <ul>
                <li><a href="">500 - 1 000 руб.</a></li>
                <li><a href="">1 000 - 1 500 руб.</a></li>
                <li><a href="">1 500 - 3 000 руб.</a></li>
                <li><a href="">3 000 - 5 000 руб.</a></li>
                <li><a href="">5 000 - 15 000 руб.</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Регион <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Срочная доставка <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Объем <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Год урожая <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Сочетания <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Сорт винограда <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Тип вина <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Рейтинг Wine Spectator <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Рейтинг Robert Parker <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
            <li class="js-section-toggler is-collapsed">
              <span>Все рейтинги <span class="section-toggler"></span></span>
              <ul>
                <li><a href="">Опция 1</a></li>
                <li><a href="">Опция 2</a></li>
              </ul>
            </li>
          </ul>
        </li>
        <li><a href="">Пиво</a></li>
        <li><a href="">Шампанское</a></li>
        <li><a href="">Виски</a></li>
        <li><a href="">Текила</a></li>
        <li><a href="">Коньяк</a></li>
        <li><a href="">Арманьяк</a></li>
        <li><a href="">Водка</a></li>
        <li><a href="">Бокалы</a></li>
        <li><a href="">Ром</a></li>
        <li><a href="">Наборы</a></li>
        <li><a href="">Джин</a></li>
        <li><a href="">Шоколад</a></li>
        <li><a href="">Граппа</a></li>
        <li><a href="">Деликатесы</a></li>
        <li><a href="">Ликер</a></li>
        <li class="bb"><a href="">Все товары</a></li>
        <li class="bb"><a href="">Со скидкой</a></li>
      </ul>
    </div>
    <div class="service-menu">
      <ul>
        <li class="blog-item"><a href="">Блог</a></li>
        <li class="info-item"><a href="">Как купить?</a></li>
        <li class="clients-item"><a href="">Покупателям</a></li>
        <li class="fav-item"><a href="">Избранное (0)</a></li>
        <li class="profile-item"><a href="">Личный кабинет</a></li>
      </ul>
    </div>
    <div class="mobile-menu--footer">
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <div class="mobile-menu--phone">
          <a href="tel:<?php echo $phone->getClearPhone();?>">
            <?php echo $phone->value.' '.$phone->description;?>
          </a>
        </div>
      <?php }?>

      <?php if( $workTime = ViewHelper::contact()->notice ) {?>
        <div class="mobile-menu--worktime">
          <?php echo $workTime;?>
        </div>
      <?php }?>

      <div class="mobile-menu--socials-caption">Присоединяйтесь:</div>
      <div class="mobile-menu--socials">
        <a href="" target="_blank" class="sm-fb"></a>
        <a href="" target="_blank" class="sm-vk"></a>
        <a href="" target="_blank" class="sm-inst"></a>
        <a href="" target="_blank" class="sm-ok"></a>
        <a href="" target="_blank" class="sm-gplus"></a>
        <a href="" target="_blank" class="sm-twit"></a>
      </div>
    </div>
  </div>
</header>