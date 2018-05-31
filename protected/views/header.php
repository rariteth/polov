<?php
/**
 * @var FController $this
 */
?>

<?php /* data-storage-id должен изменяться при смене контента баннера
         на случай, если пользователь скрыл блок с информацией,
         после чего на сайте вывесили новый блок
       */ ?>
<div class="pre-header js-pre-header" data-storage-id="1">
  <div class="pre-header--flex-container">
    <div class="pre-header--content">
      <button class="pre-header--close js-close-pre-header"></button>
      <p>
        Социальная миссия проекта Обойма – информировать вас о лучших предложениях и ценах на качественную  продукцию!
      </p>
      <p>
        Мы НЕ являемся интернет витриной, интернет магазином, площадкой по продаже алкоголя. Мы НЕ продаём алкоголь, но мы знаем о нем многое и готовы делится этой информацией с вами! Наши эксперты проконсультируют вас, предоставят исчерпывающую информацию по вашему запросу. При необходимости, мы подберем и отрекомендуем надёжного поставщика, с качественной, легальной продукцией и с гарантированно лучшей ценой!
      </p>
    </div>
  </div>
</div>

<header class="header">
  <div class="wrapper">
    <a class="mobile-menu-link not-desktop js-toggle-mobile-menu" href="#mobile-menu"><span class="bars"></span></a>

    <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
      Обойма
    </a>

    <div class="header--left">
      <?php if( ViewHelper::contact() ) {?>
        <div class="text-center">
          <div class="header--phones">
            <?php foreach(ViewHelper::phones() as $phone) {?>
              <div class="item">
                <a href="tel:<?php echo $phone->getClearPhone();?>">
                  <?php echo $phone->value.' '.$phone->description;?>
                </a>
              </div>
            <?php }?>
          </div>
        </div>

        <div class="header--left-bottom">
          <div class="header--worktime only-desktop">
            <?php if( $workTime = ViewHelper::contact()->notice ) {?>
              <?php echo $workTime;?>
            <?php }?>
          </div>

          <a class="header--callback-link js-overlay not-mobile" href="#callback-popup">Обратный звонок</a>

          <div class="header--link-with-dropdown only-desktop">
            <a class="header--info-link">Покупателям</a>
            <ul class="dropdown">
              <?php /* foreach($this->getMenuBuilder()->getMenu('buyers') as $item) { ?>
                <li><a href="<?php echo $item->getUrl()?>"><?php echo $item->getLabel()?></a></li>
              <?php } */ ?>
              <li><a href="">Как купить?</a></li>
              <li><a href="">Доставка</a></li>
              <li><a href="">Рассрочка</a></li>
              <li><a href="">Возврат</a></li>
            </ul>
          </div>
        </div>
      <?php }?>
    </div>

    <div class="header--right">
      <div class="header--right-top only-desktop">
        <a class="header--address-link" href="">Адрес шоу-рума</a>

        <?php if (true) { ?>
          <a class="header--profile-link" href="">Александр Петров</a>
          <a class="header--logout-link" href="">Выход</a>
        <?php } else { ?>
          <a class="header--profile-link" href="">Вход с паролем</a>
        <?php } ?>
      </div>

      <div class="header--right-bottom">
        <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="header--search not-mobile">
          <?php
            $this->widget('SearchWidget', array(
              'value' => $this->id === 'search' && isset($this->query) ? $this->query : '',
              'inputOptions' => array(
                'class' => 'inp',
                'placeholder' => 'Поиск по сайту',
              )
            ));
          ?>
          <input class="btn" type="submit" value="Найти">
        </form>

        <?php $this->renderPartial('/_basket_header');?>

        <?php $this->renderPartial('/_favorite_header', $_data_);?>
      </div>
    </div>
  </div>
</header>

<?php // $this->renderPartial('/_menu', $_data_);?>

<nav class="main-menu only-desktop js-menu">
  <div class="wrapper">
    <ul>
      <li class="has-dropdown">
        <a href="">Каталог обоев</a>
        <div class="dropdown">
          <ul class="wrapper">
            <li class="dropdown--column">
              <span class="dropdown--caption">Помещение</span>
              <ul>
                <li><a href="">Детская</a></li>
                <li><a href="">Кухня</a></li>
                <li><a href="">Прихожая</a></li>
                <li><a href="">Гостиная</a></li>
                <li><a href="">Спальня</a></li>
                <li><a href="">Комната</a></li>
                <li><a href="">Коридор</a></li>
                <li><a href="">Офис</a></li>
                <li><a href="">Кабинет</a></li>
              </ul>
            </li>
            <li class="dropdown--column">
              <span class="dropdown--caption">Тип</span>
              <ul>
                <li><a href="">Обои под покраску</a></li>
                <li><a href="">Флизелиновые обои</a></li>
                <li><a href="">Текстильные обои</a></li>
                <li><a href="">Виниловые обои</a></li>
                <li><a href="">Бумажные обои</a></li>
                <li><a href="">Стеклярус</a></li>
                <li><a href="">Флоковые обои</a></li>
                <li><a href="">Натуральные обои</a></li>
              </ul>
            </li>
            <li class="dropdown--column">
              <span class="dropdown--caption">Цена</span>
              <ul>
                <li><a href="">До 2 000</a></li>
                <li><a href="">От 2 000 до 4 000</a></li>
                <li><a href="">От 4 000 до 6 000</a></li>
                <li><a href="">От 6 000 до 8 000</a></li>
                <li><a href="">Свыше 8 000</a></li>
                <li><a href="">Обои со скидкой</a></li>
              </ul>
            </li>
            <li class="dropdown--column dropdown--column_colors">
              <span class="dropdown--caption">Цвет</span>
              <ul>
                <li class="item"><a href="" style="background-color: #eb5757"></a></li>
                <li class="item"><a href="" style="background-color: #f2c94c"></a></li>
                <li class="item"><a href="" style="background-color: #f2f2f2"></a></li>
                <li class="item"><a href="" style="background-color: #219653"></a></li>
                <li class="item"><a href="" style="background-color: #6fcf97"></a></li>
                <li class="item"><a href="" style="background-color: #2f80ed"></a></li>
                <li class="item"><a href="" style="background-color: #2d9cdb"></a></li>
                <li class="item"><a href="" style="background-color: #9b51e0"></a></li>
                <li class="item"><a href="" style="background-color: #7d94d8"></a></li>
                <li class="item"><a href="" style="background-color: #e7bd8d"></a></li>
                <li class="item"><a href="" style="background-color: #5ca5e1"></a></li>
                <li class="item"><a href="" style="background-color: #333146"></a></li>
                <li class="item"><a href="" style="background-color: #f2e4e8"></a></li>
                <li class="item"><a href="" style="background-color: #97cdfa"></a></li>
                <li class="item"><a href="" style="background-color: #828282"></a></li>
              </ul>
            </li>
            <li class="dropdown--column">
              <span class="dropdown--caption">
                Популярные рисунки
                <a href="" class="dropdown--more-link">Все рисунки</a>
              </span>
              <ul>
                <li><a href="">Детский для мальчиков</a></li>
                <li><a href="">Детский для девочек</a></li>
                <li><a href="">Дамаск</a></li>
                <li><a href="">Вензель</a></li>
                <li><a href="">Вазоны</a></li>
                <li><a href="">Медальоны</a></li>
                <li><a href="">Королевская лилия</a></li>
                <li><a href="">Восточный</a></li>
                <li><a href="">Цветы</a></li>
              </ul>
            </li>
            <li class="dropdown--column dropdown--column_multicolumn">
              <span class="dropdown--caption">
                Популярные бренды
                <a href="" class="dropdown--more-link">Все бренды</a>
              </span>
              <ul>
                <li><a href="">A Street Prints</a></li>
                <li><a href="">Alev Designs</a></li>
                <li><a href="">Arcadia (Thibaut)</a></li>
                <li><a href="">ARLIN</a></li>
                <li><a href="">A.S.CREATION</a></li>
                <li><a href="">Antonina Vella</a></li>
                <li><a href="">Architector</a></li>
                <li><a href="">ARTE</a></li>
                <li><a href="">Affresco</a></li>
                <li><a href="">Applico</a></li>
                <li><a href="">ARCHITECTS PAPER</a></li>
                <li><a href="">Arthouse</a></li>
              </ul>
              <div class="dropdown--catalogue-link">
                <a href="">Показать все обои (около 50 000 артикулов)</a>
              </div>
            </li>
          </ul>
        </div>
      </li>
      <li><a href="">Коллекции</a></li>
      <li><a href="">Распродажа</a></li>
      <li><a href="">Доставка и оплата</a></li>
      <li><a href="">Контакты</a></li>
    </ul>
  </div>
</nav>

<?php // $this->renderPartial('/_mobile-menu');?>

<div class="mobile-menu js-menu" id="mobile-menu">
  <div class="mobile-menu--auth">
    <?php if (true) { ?>
      <a class="mobile-menu--profile-link" href="">Александр Петров</a>
      <a class="mobile-menu--logout-link" href="">Выход</a>
    <?php } else { ?>
      <a class="mobile-menu--profile-link" href="">Вход с паролем</a>
    <?php } ?>
  </div>
  <ul>
    <li class="has-dropdown">
      <a href="#">Каталог обоев <span class="toggler js-toggle-menu-item"></span></a>
      <ul class="dropdown">
        <li class="has-dropdown">
          <a class="dropdown--caption">Помещение</a>
          <ul class="dropdown">
            <li><a href="">Детская</a></li>
            <li><a href="">Кухня</a></li>
            <li><a href="">Прихожая</a></li>
            <li><a href="">Гостиная</a></li>
            <li><a href="">Спальня</a></li>
            <li><a href="">Комната</a></li>
            <li><a href="">Коридор</a></li>
            <li><a href="">Офис</a></li>
            <li><a href="">Кабинет</a></li>
          </ul>
        </li>
        <li class="has-dropdown">
          <a class="dropdown--caption">Тип</a>
          <ul class="dropdown">
            <li><a href="">Обои под покраску</a></li>
            <li><a href="">Флизелиновые обои</a></li>
            <li><a href="">Текстильные обои</a></li>
            <li><a href="">Виниловые обои</a></li>
            <li><a href="">Бумажные обои</a></li>
            <li><a href="">Стеклярус</a></li>
            <li><a href="">Флоковые обои</a></li>
            <li><a href="">Натуральные обои</a></li>
          </ul>
        </li>
        <li class="has-dropdown">
          <a class="dropdown--caption">Цена</a>
          <ul class="dropdown">
            <li><a href="">До 2 000</a></li>
            <li><a href="">От 2 000 до 4 000</a></li>
            <li><a href="">От 4 000 до 6 000</a></li>
            <li><a href="">От 6 000 до 8 000</a></li>
            <li><a href="">Свыше 8 000</a></li>
            <li><a href="">Обои со скидкой</a></li>
          </ul>
        </li>
        <li class="has-dropdown mobile-menu--colors">
          <a class="dropdown--caption">Цвет</a>
          <ul class="dropdown">
            <li class="item"><a href="" style="background-color: #eb5757"></a></li>
            <li class="item"><a href="" style="background-color: #f2c94c"></a></li>
            <li class="item"><a href="" style="background-color: #f2f2f2"></a></li>
            <li class="item"><a href="" style="background-color: #219653"></a></li>
            <li class="item"><a href="" style="background-color: #6fcf97"></a></li>
            <li class="item"><a href="" style="background-color: #2f80ed"></a></li>
            <li class="item"><a href="" style="background-color: #2d9cdb"></a></li>
            <li class="item"><a href="" style="background-color: #9b51e0"></a></li>
            <li class="item"><a href="" style="background-color: #7d94d8"></a></li>
            <li class="item"><a href="" style="background-color: #e7bd8d"></a></li>
            <li class="item"><a href="" style="background-color: #5ca5e1"></a></li>
            <li class="item"><a href="" style="background-color: #333146"></a></li>
            <li class="item"><a href="" style="background-color: #f2e4e8"></a></li>
            <li class="item"><a href="" style="background-color: #97cdfa"></a></li>
            <li class="item"><a href="" style="background-color: #828282"></a></li>
          </ul>
        </li>
        <li class="has-dropdown">
          <a class="dropdown--caption">Популярные рисунки</a>
          <ul class="dropdown">
            <li><a href="">Детский для мальчиков</a></li>
            <li><a href="">Детский для девочек</a></li>
            <li><a href="">Дамаск</a></li>
            <li><a href="">Вензель</a></li>
            <li><a href="">Вазоны</a></li>
            <li><a href="">Медальоны</a></li>
            <li><a href="">Королевская лилия</a></li>
            <li><a href="">Восточный</a></li>
            <li><a href="">Цветы</a></li>
            <li><a href="">Все рисунки</a></li>
          </ul>
        </li>
        <li class="has-dropdown dropdown--column_multicolumn">
          <a class="dropdown--caption">Популярные бренды</a>
          <ul class="dropdown">
            <li><a href="">A Street Prints</a></li>
            <li><a href="">Alev Designs</a></li>
            <li><a href="">Arcadia (Thibaut)</a></li>
            <li><a href="">ARLIN</a></li>
            <li><a href="">A.S.CREATION</a></li>
            <li><a href="">Antonina Vella</a></li>
            <li><a href="">Architector</a></li>
            <li><a href="">ARTE</a></li>
            <li><a href="">Affresco</a></li>
            <li><a href="">Applico</a></li>
            <li><a href="">ARCHITECTS PAPER</a></li>
            <li><a href="">Arthouse</a></li>
            <li><a href="">Все бренды</a></li>
          </ul>
          <div class="dropdown--catalogue-link">
            <a href=""><span>Показать все обои<br> (около 50 000 артикулов)</span></a>
          </div>
        </li>
      </ul>
    </li>
    <li><a href="">Коллекции</a></li>
    <li><a href="">Распродажа</a></li>
    <li><a href="">Доставка и оплата</a></li>
    <li><a href="">Контакты</a></li>
  </ul>
  <div class="mobile-menu--footer">
    <div class="mobile-menu--worktime">
      Режим работы
      <?php if( $workTime = ViewHelper::contact()->notice ) {?>
        <?php echo $workTime;?>
      <?php }?>
    </div>

    <div class="mobile-menu--clients">
      <ul>
        <li class="has-dropdown">
          <a>Покупателям</a>
          <ul class="dropdown">
            <li><a href="">Как купить?</a></li>
            <li><a href="">Доставка</a></li>
            <li><a href="">Рассрочка</a></li>
            <li><a href="">Возврат</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</div>
