<?php
/**
 * @var FController $this
 */
?>

<header class="header">

  <div class="header__top">
    <div class="header__wrapper wrapper">
      <a class="header__burger not-desktop js-toggle-mobile-menu" href="#mobile-menu"><i class="icon"></i></a>
      <div class="header__logo-container">
        <a class="header__logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
          ПоловЪ
        </a>
        <div class="header__tagline">
          салон<br> напольных покрытий
        </div>
      </div>
      <a class="header__address" href="<?php echo $this->createUrl('contact/index') ?>">Адреса салонов</a>
      <?php if( ViewHelper::contact() ) {?>
        <div class="header__phones">
          <?php foreach(ViewHelper::phones() as $phone) {?>
            <div class="item">
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.' '.$phone->description;?>
              </a>
            </div>
          <?php }?>
          <a class="header__callback js-overlay" href="#callback-popup">Обратный звонок</a>
        </div>
      <?php }?>
      <div class="header__menu">
        <button class="header__menu-toggler js-toggle-header-menu">Меню<i class="icon"></i></button>
        <?php // ViewHelper::menu($this->getMenuBuilder()->getTopMenu(['itemClass' => 'has-dropdown', 'wrapperClass' => 'wrapper']), [], ['menuWrapperTag' => false]) ?>
        <ul>
          <li><a href="">О компании</a></li>
          <li><a href="">Отзывы</a></li>
          <li><a href="">Доставка и оплата</a></li>
          <li><a href="">Гарантии</a></li>
          <li><a href="">Контакты</a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="header__bottom">
    <div class="header__wrapper wrapper">
      <a class="header__logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
        ПоловЪ
      </a>
      <?php $this->renderPartial('/_menu', $_data_);?>
      <div class="header__icons-group">
        <a class="header__icon header__icon--search js-overlay" href="#search-popup"></a>
        <?php $this->renderPartial('/_favorite_header', $_data_);?>
        <a class="header__icon header__icon--compare not-small-mobile" href=""></a>
        <?php $this->renderPartial('/_basket_header');?>
      </div>
    </div>
  </div>

  <div class="popup search-popup" id="search-popup">
    <div class="popup__header">
      <div class="wrapper">
        <div class="popup__logo-container">
          <div class="popup__logo">ПоловЪ</div>
          <div class="popup__tagline">
            салон<br> напольных покрытий
          </div>
        </div>
        <button class="popup__close js-close-popup"></button>
      </div>
    </div>
    <div class="popup__content">
      <div class="wrapper">
        <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="search-popup__form">
          <?php
            $this->widget('SearchWidget', array(
              'value' => $this->id === 'search' && isset($query) ? $query : '',
              'inputOptions' => array(
                'class' => 'inp js-autofocus-inp',
                'placeholder' => 'Поиск',
              )
            ));
          ?>
          <button class="btn" type="submit"></button>
        </form>
        <div class="search-popup__results" id="search-results"></div>
      </div>
    </div>
  </div>

</header>
