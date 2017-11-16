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
      <a class="header--logo" href="<?php echo $this->createUrl('index/index') ?>" rel="home">KupimVamVino</a>

      <div class="header--col">
        <?php if( ViewHelper::contact() )
        { ?>

          <div class="header--row">
            <div class="header--phones">
              <?php foreach(ViewHelper::phones() as $phone)
              { ?>
                <?php $phone->renderPhone(['class' => 'js-mobile-phone']); ?><br>
              <?php } ?>
              <div class="popup mobile-phones-popup" id="mobile-phones">
                <div class="phones-popup--close js-close-phones-popup"></div>
                <?php foreach(ViewHelper::phones() as $phone)
                { ?>
                  <?php $phone->renderPhone(['class' => 'phone-item']); ?><br>
                <?php } ?>
                <div class="mobile-phones-popup--button">
                  <a href="#callback-popup" class="js-overlay js-mobile-callback-link callback-link">Перезвонить мне</a>
                </div>
              </div>
            </div>
          </div>

          <div class="header--row only-desktop">
            <div class="header--worktime">
              <?php if( $workTime = ViewHelper::contact()->notice )
              { ?>
                <?php echo $workTime; ?>
              <?php } ?>
            </div>
          </div>

        <?php } ?>
      </div>

      <div class="header--col search-col">

        <div class="header--row flex-group justify header--address-row">
          <a href="#callback-popup" class="header--callback-link js-overlay">Обратный звонок</a>
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'blog']) ?>"
             class="header--blog-link not-mobile">Блог</a>
          <?php $this->renderPartial('/_favorite_header'); ?>
          <?php /* <a href="<?php echo $this->createUrl('contact/index');?>" class="header--contact-link">Адреса магазинов</a> */ ?>
        </div>

        <a href="<?php echo $this->createUrl('search/index')?>" class="header--mobile-search-link only-mobile js-mobile-search-link"></a>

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
          <span class="header--search-close only-mobile js-close-mobile-search"></span>
        </form>

      </div>

      <div class="header--col not-mobile">
        <div class="header--row only-desktop has-dropdown">
          <a class="header--howto-link">Покупателям</a>
          <ul class="dropdown">
            <li>
              <a href="<?php echo $this->createUrl('info/index', ['url' => 'about']) ?>" class="header--about-link">О
                компании</a>
            </li>
            <li>
              <a href="<?php echo $this->createUrl('info/index', ['url' => 'how_buy']) ?>" class="header--clients-link">Как
                купить?</a>
            </li>
          </ul>
        </div>

        <div class="header--row">
          <?php if( Yii::app()->user->isGuest )
          { ?>
            <a href="#login-popup" class="header--profile-link js-overlay">
              Личный кабинет
            </a>
          <?php }
          else
          { ?>
            <a href="<?php echo $this->createUrl('user/data'); ?>" class="header--profile-link">
              <?php echo Yii::app()->user->getName(); ?>
            </a>
          <?php } ?>
        </div>
      </div>

      <div class="header--col">
        <div class="header--row only-desktop has-dropdown">
          <a class="header--cooperation-link">Сотрудничество</a>
          <ul class="dropdown">
            <li>
              <a href="<?php echo $this->createUrl('info/index', ['url' => 'suppliers']) ?>" class="header--suppliers-link">Поставщикам</a>
            </li>
            <li>
              <a href="<?php echo $this->createUrl('info/index', ['url' => 'partners']) ?>" class="header--partners-link">Партнерам</a>
            </li>
          </ul>
        </div>

        <div class="header--row">
          <?php $this->renderPartial('/_basket_header'); ?>
        </div>
      </div>

    </div>
  </div>

  <?php $this->renderPartial('/_top_menu', $_data_); ?>
</header>
