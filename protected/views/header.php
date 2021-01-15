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
        <div class="header__phones" id="header-phones">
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
        <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu()) ?>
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
          <button class="btn" type="submit"></button>
        </form>
        <div class="search-popup__results" id="search-results"></div>
        <?php /*
        <div class="search-popup__results">
          <div class="search-popup__results-list">
            <div class="search-popup__results-group">
              <div class="search-popup__results-caption">Товары</div>
              <ul>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li><a href="">SPC винил Alpine Floor Grand Sequoia ECO 11-5 Камфора</a></li>
                <li class="search-popup__results-more"><a href="">Показать ещё</a></li>
              </ul>
            </div>
            <div class="search-popup__results-group">
              <div class="search-popup__results-caption">Бренды</div>
              <ul>
                <li><a href="">Alpine Floor</a></li>
                <li><a href="">Alpine Floor</a></li>
                <li><a href="">Alpine Floor</a></li>
              </ul>
            </div>
            <div class="search-popup__results-group">
              <div class="search-popup__results-caption">Статьи</div>
              <ul>
                <li><a href="">Новинка! Замковая LVT плитка Moduleo LayRed с подложкой!</a></li>
                <li><a href="">Новинка! Замковая LVT плитка Moduleo LayRed с подложкой!</a></li>
                <li><a href="">Новинка! Замковая LVT плитка Moduleo LayRed с подложкой!</a></li>
                <li><a href="">Новинка! Замковая LVT плитка Moduleo LayRed с подложкой!</a></li>
              </ul>
            </div>
            <div class="search-popup__results-group">
              <div class="search-popup__results-caption">Категории</div>
              <ul>
                <li><a href="">Виниловый пол</a></li>
                <li><a href="">Виниловый пол</a></li>
                <li><a href="">Виниловый пол</a></li>
                <li><a href="">Виниловый пол</a></li>
              </ul>
            </div>
          </div>
        </div>
        */ ?>
      </div>
    </div>
  </div>

</header>

<div class="mobile-menu" id="mobile-menu">
  <div class="mobile-menu__header">
    <button class="mobile-menu__close js-toggle-mobile-menu"></button>
  </div>
  <div class="mobile-menu__catalogue js-menu">
    <?php $menu = ViewHelper::mergeMenu($this->getMenuBuilder()->getCatalogExtendedMenu());?>
    <ul>
      <?php foreach($menu as $item) {?>
        <?php if( empty($item['items']) ) {?>
          <li class="<?php echo !empty($item['cssclass']) ? $item['cssclass'] : '';?>"><a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a></li>
        <?php } else {?>
          <li class="has-dropdown">
            <a href="<?php echo CHtml::normalizeUrl($item['url']);?>"><?php echo $item['label'];?></a>
            <ul class="dropdown dropdown--first-level">
              <li class="dropdown__back-link js-menu-back"></li>
              <li><a href="<?php echo CHtml::normalizeUrl($item['url']);?>">Все товары</a></li>
              <?php foreach($item['items'] as $level2) {?>
                <?php if( empty($level2['items']) ) {?>
                  <li><a href="<?php echo CHtml::normalizeUrl($level2['url']);?>"><?php echo $level2['label'];?></a></li>
                <?php } else {?>
                <li class="has-dropdown">
                  <a href="<?php echo CHtml::normalizeUrl($level2['url']);?>"><?php echo $level2['label'];?></a>
                  <ul class="dropdown dropdown--second-level">
                    <li class="dropdown__back-link js-menu-back"></li>
                    <li><a href="<?php echo CHtml::normalizeUrl($level2['url']);?>">Все товары</a></li>
                    <?php foreach($level2['items'] as $level3) {?>
                      <?php if( $level3['sysname'] =='column' && !empty($level3['items']) ) {?>
                        <li class="dropdown__column">
                          <span class="dropdown__caption"><?php echo $level3['label'];?></span>
                          <ul>
                            <?php foreach($level3['items'] as $level4) {?>
                              <li><a href="<?php echo CHtml::normalizeUrl($level4['url']);?>"><?php echo $level4['label'];?></a></li>
                            <?php }?>
                          </ul>
                        </li>
                      <?php } else {?>
                        <li><a href="<?php echo CHtml::normalizeUrl($level3['url']);?>"><?php echo $level3['label'];?></a></li>
                      <?php }?>
                    <?php }?>
                  </ul>
                </li>
                <?php }?>
              <?php }?>
            </ul>
          </li>
          <?php }?>
      <?php }?>
    </ul>
  </div>
  <div class="mobile-menu__info js-menu">
    <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu()) ?>
    <a class="mobile-menu__address" href="<?php echo $this->createUrl('contact/index') ?>">Адреса салонов</a>
  </div>
  <?php if( ViewHelper::contact() ) {?>
    <div class="mobile-menu__phones">
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <div class="item">
          <a href="tel:<?php echo $phone->getClearPhone();?>">
            <?php echo $phone->value.' '.$phone->description;?>
          </a>
        </div>
      <?php }?>
    </div>
  <?php }?>
</div>
