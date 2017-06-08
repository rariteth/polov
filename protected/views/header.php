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
      <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">KupimVamVino</a>

      <div class="header--col">
        <?php if( ViewHelper::contact() ) {?>

          <div class="header--row">
            <div class="header--phones">
              <?php foreach(ViewHelper::phones() as $phone) {?>
                <a href="tel:<?php echo $phone->getClearPhone();?>" class="js-mobile-phone">
                  <?php echo $phone->value.' '.$phone->description;?>
                </a><br>
              <?php }?>
              <div class="popup mobile-phones-popup" id="mobile-phones">
                <div class="phones-popup--close js-close-phones-popup"></div>
                <?php foreach(ViewHelper::phones() as $phone) {?>
                  <a href="tel:<?php echo $phone->getClearPhone();?>" class="phone-item">
                    <?php echo $phone->value.' '.$phone->description;?>
                  </a><br>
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
          <?php /* <a href="<?php echo $this->createUrl('contact/index');?>" class="header--contact-link">Адреса магазинов</a> */ ?>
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
            <a href="<?php echo $this->createUrl('info/index', ['url' => 'blog'])?>" class="header--blog-link">Блог</a>
          </div>
          <div class="header--row">&nbsp;</div>
        </div>

      <div class="header--col only-desktop">
        <div class="header--row">
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'how_buy'])?>" class="header--howto-link">Как купить?</a>
        </div>
        <div class="header--row">&nbsp;</div>
      </div>

      <div class="header--col not-mobile">
        <div class="header--row only-desktop">
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'clients'])?>" class="header--clients-link">Покупателям</a>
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
</header>