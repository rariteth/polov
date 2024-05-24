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
        <a class="header__logo" <?php echo(Yii::app()->controller->route != 'index/index' ?'href="'.$this->createUrl('index/index').'"' : '' ) ?> rel="home">
          ПоловЪ
        </a>
        <div class="header__tagline">
          Профессиональный салон<br>напольных покрытий <br>с 2012г.
        </div>
      </div>
      <a class="header__address js-overlay" href="#city-popup" data-event="click" data-event-name="cityopen">Ваш регион: <span><?=$this->curcity['real']?></span></a>
      <?php if( ViewHelper::contact() ) {?>
        <div class="header__phones" id="header-phones">
          <?php foreach(ViewHelper::phones() as $phone) {?>
            <div class="item">
              <a href="tel:<?php echo $phone->getClearPhone();?>" data-event="click" data-event-name="clicktel" >
                <?php echo $phone->value.' '.$phone->description;?>
              </a>
            </div>
          <?php }?>
          <i class="header-call-time__hint js-call-popup">
            <div class="header-call-time__hint-content js-call-popup-content">
              <p>Колл-центр:</p>
              <p><span style="color: #f2874b">Пн - Вс</span> с 9:00 до 19:00</p>
            </div>
          </i>
          <a class="header__callback js-overlay" href="#callback-popup" data-event="click" data-event-name="callopen">Обратный звонок</a>
        </div>
      <?php }?>
      <div class="header__menu">
        <button class="header__menu-toggler js-toggle-header-menu">Меню<i class="icon"></i></button>
        <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu()) ?>
      </div>
    </div>
  </div>

  <div class="header__bottom">
    <div class="header__wrapper wrapper">
      <a class="header__logo"  <?php echo(Yii::app()->controller->route != 'index/index' ?'href="'.$this->createUrl('index/index').'"' : '' ) ?> rel="home">
        ПоловЪ
      </a>
      <?php $this->renderPartial('/_menu', $_data_);?>
      <div class="header__icons-group">
        <a class="header__icon header__icon--mobile-phones js-overlay" href="#header-phones"></a>
        <a class="header__icon header__icon--search js-overlay" href="#search-popup"></a>
        <?php $this->renderPartial('//favorite/_favorite_header', $_data_);?>
        <?php $this->renderPartial('//compare/_compare_header', $_data_);?>
        <?php $this->renderPartial('/_basket_header');?>
      </div>
    </div>
  </div>

  <div class="popup search-popup" id="search-popup">
    <?php /*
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
    */ ?>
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
          <!-- <a href="#!" class="clear-btn"></a> -->
          <button type='reset' class="clear-btn"></button>
          <button class="btn" type="submit"></button>
        </form>

        <div class="search-popup__results" id="search-results"></div>
        <div class="search-popup__results" id="search-text-results"></div>
      </div>
    </div>
  </div>

</header>

<?php $this->renderPartial('/_mobile_menu', $_data_);?>
