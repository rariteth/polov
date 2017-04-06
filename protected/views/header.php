<?php
/**
 * @var FController $this
 */
?>

<header class="header">
  <div class="wrapper wide">
    <div class="header--inner">

      <a href="#mobile-menu" class="header--menu-link not-desktop js-menu-link"><span class="bars"></span></a>

      <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
        KupimVamVino
      </a>

      <div class="header--col">
        <?php if( ViewHelper::contact() ) {?>

          <div class="header--row">
            <div class="header--phones">
              <?php foreach(ViewHelper::phones() as $phone) {?>
                <a href="tel:<?php echo $phone->getClearPhone();?>">
                  <?php echo $phone->value.' '.$phone->description;?>
                </a>
              <?php }?>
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
              'htmlOptions' => array(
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

      <div class="header--col not-small-mobile">
        <div class="header--row only-desktop">
          <a href="" class="header--clients-link">Покупателям</a>
        </div>

        <div class="header--row">
          <?php if( Yii::app()->user->isGuest ) { ?>
            <a href="<?php echo $this->createUrl('user/login'); ?>" class="header--profile-link">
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
        <div class="header--row not-small-mobile">
          <div class="header--fav-link">
            Избранное <span class="counter">(0)</span>
          </div>
        </div>

        <div class="header--row">
          <?php $this->renderPartial('/_basket_header');?>
        </div>
      </div>

    </div>
  </div>

  <nav class="header--menu only-desktop">
    <ul class="wrapper">
      <li class="has-dropdown">
        <a href="#">Вино</a>
        <div class="dropdown-wrapper">
          <ul class="dropdown double-dropdown">
            <li class="menu--filters column-group-menu">
              <ul>
                <li class="menu--column">
                  <ul>
                    <li class="menu--group colors-group">
                      <span class="menu-group--caption">Цвет</span>
                      <ul>
                        <li class="menu--red-wine"><a href="#">Красное</a></li>
                        <li class="menu--pink-wine"><a href="#">Розовое</a></li>
                        <li class="menu--white-wine"><a href="#">Белое</a></li>
                      </ul>
                    </li>

                    <li class="menu--group">
                      <span class="menu-group--caption">Содержание сахара</span>
                      <ul>
                        <li><a href="#">Сухое</a></li>
                        <li><a href="#">Полусухое</a></li>
                        <li><a href="#">Полусладкое</a></li>
                        <li><a href="#">Сладкое</a></li>
                      </ul>
                    </li>
                  </ul>
                </li>

                <li class="menu--column">
                  <ul>
                    <li class="menu--group">
                      <span class="menu-group--caption">Цена</span>
                      <ul>
                        <li><a href="#">500 - 1 000 руб.</a></li>
                        <li><a href="#">1 000 - 1 500 руб.</a></li>
                        <li><a href="#">1 500 - 3 000 руб.</a></li>
                        <li><a href="#">3 000 - 5 000 руб.</a></li>
                        <li><a href="#">5 000 - 15 000 руб.</a></li>
                        <li><a href="#">15 000 - 30 000 руб.</a></li>
                        <li><a href="#">30 000 руб. и выше</a></li>
                      </ul>
                    </li>

                    <li class="menu--group">
                      <span class="menu-group--caption">По событиям</span>
                      <ul>
                        <li><a href="#">Вино в подарок</a></li>
                        <li><a href="#">Для шумных вечеринок</a></li>
                        <li><a href="#">На природе</a></li>
                        <li><a href="#">Для двоих</a></li>
                      </ul>
                    </li>
                  </ul>
                </li>
              </ul>
            </li>

            <li class="menu--body column-group-menu">
              <ul>
                <li class="menu--column">
                  <ul>
                    <li class="menu--group countries-group">
                      <a href="#" class="menu-group--caption">Страны</a>
                      <ul>
                        <li class="flag-au"><a href="#">Австралия <span class="counter">1441</span></a></li>
                        <li class="flag-de"><a href="#">Германия <span class="counter">655</span></a></li>
                        <li class="flag-ge"><a href="#">Грузия <span class="counter">420</span></a></li>
                        <li class="flag-es"><a href="#">Испания <span class="counter">4080</span></a></li>
                        <li class="flag-it"><a href="#">Италия <span class="counter">16848</span></a></li>
                        <li class="flag-fr"><a href="#">Франция <span class="counter">18025</span></a></li>
                        <li class="flag-cl"><a href="#">Чили <span class="counter">2683</span></a></li>
                        <li class="flag-za"><a href="#">ЮАР <span class="counter">1012</span></a></li>
                        <li class="all"><a href="#">ВСЕ</a></li>
                      </ul>
                    </li>
                  </ul>
                </li>

                <li class="menu--column">
                  <ul>
                    <li class="menu--group">
                      <a href="#" class="menu-group--caption">Популярное вино</a>
                      <ul>
                        <li><a href="#">Кьянти</a></li>
                        <li><a href="#">Бордо</a></li>
                        <li><a href="#">Просекко</a></li>
                        <li><a href="#">Риоха</a></li>
                        <li><a href="#">Шабли</a></li>
                        <li><a href="#">Бургундия</a></li>
                        <li><a href="#">Тоскана</a></li>
                        <li><a href="#">ВСЕ</a></li>
                      </ul>
                    </li>

                    <li class="menu--group extra-menu-group">
                      <ul>
                        <li><a href="#">Вино в подарочной коробке</a></li>
                        <li><a href="#">Винные наборы</a></li>
                      </ul>
                    </li>
                  </ul>
                </li>

                <li class="menu--column menu-slider-column">
                  <div class="menu-slider-column--caption">Вина<br> со срочной доставкой</div>
                  <div class="vitrine tile-view menu-slider js-menu-slider">
                    <a href="#" class="product">
                      <div class="product--image">
                        <img src="/f/images/product.jpg" alt="" />
                      </div>
                      <div class="product--name">
                        Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
                      </div>
                      <div class="product--price">
                        <div class="product-price--label">
                          Цена
                        </div>
                        <div class="group">
                          <div class="old-price">500 000</div>
                          <div class="price">265 855</div>
                        </div>
                        <div cpass="product-price--currency">
                          руб.
                        </div>
                      </div>
                    </a>
                    <a href="#" class="product">
                      <div class="product--image">
                        <img src="/f/images/product.jpg" alt="" />
                      </div>
                      <div class="product--name">
                        Вино Castro Ventosa, "El Castro de Valtuille" Joven, Bierzo DO, 2015
                      </div>
                      <div class="product--price">
                        <div class="product-price--label">
                          Цена
                        </div>
                        <div class="group">
                          <div class="old-price">500 000</div>
                          <div class="price">265 855</div>
                        </div>
                        <div cpass="product-price--currency">
                          руб.
                        </div>
                      </div>
                    </a>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </li>
      <li><a href="#">Шампанское</a></li>
      <li><a href="#">Виски</a></li>
      <li><a href="#">Коньяк</a></li>
      <li><a href="#">Водка</a></li>
      <li><a href="#">Ром</a></li>
      <li><a href="#">Джин</a></li>
      <li><a href="#">Граппа</a></li>
      <li><a href="#">Ликер</a></li>
      <li><a href="#">Пиво</a></li>
      <li><a href="#">Текила</a></li>
      <li><a href="#">Арманьяк</a></li>
      <li><a href="#">Бокалы</a></li>
      <li><a href="#">Наборы</a></li>
      <li><a href="#">Шоколад</a></li>
      <li><a href="#">Деликатесы</a></li>
      <li class="menu-all"><a href="#">Все товары</a></li>
      <li class="menu-discount"><a href="#">Со скидкой</a></li>
    </ul>
  </nav>
</header>