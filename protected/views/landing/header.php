<?php
/**
 * @var FController $this
 * @var $_data_
 */
?>

<header class="header m30">
  <div class="wrapper wide">
    <div class="header--inner">

      <a href="#mobile-menu" class="header--menu-link not-desktop js-toggle-menu"><span class="bars"></span></a>
      <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>?utm_source=landinglogo" rel="home">KupimVamVino</a>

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

          <div class="header--row">&nbsp;</div>

        <?php }?>
      </div>

      <div class="header--col search-col only-desktop">
        <div class="header--row">
          <div class="header--worktime">
            <?php if( $workTime = ViewHelper::contact()->notice ) {?>
              <?php echo $workTime;?>
            <?php }?>
          </div>
        </div>
        <div class="header--row">&nbsp;</div>
      </div>

      <div class="header--col not-mobile">
        <div class="header--row flex-group justify header--address-row">
          <a href="#callback-popup" class="header--callback-link js-overlay">Обратный звонок</a>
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

    </div>
  </div>
</header>