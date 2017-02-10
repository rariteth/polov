<?php
/**
 * @var FController $this
 */
?>

<header class="header">
  <div class="header--top-stripe">
    <div class="wrapper level-1-paddings group">

      <?php $this->renderOverride('_top_menu')?>

      <div class="header--work-hours">
        Время работы: кол-центр 9:00-21:00, магазин 10:00-21:00
      </div>

      <div class="menu horizontal-menu top-menu fr">
        <ul>
          <?php if( Yii::app()->user->isGuest ) { ?>
            <li class="auth-link"><a href="<?php echo $this->createUrl('user/login')?>">Авторизация</a></li>
          <?php } else { ?>
            <li class="auth-link">
              <a href="<?php echo $this->createUrl('user/data'); ?>">
                <span class="username"><?php echo Yii::app()->user->getName()?></span>
              </a>
            </li>
            <li>
              <a href="<?php echo $this->createUrl('user/logout') ?>" class="hd-login-btn"><span>Выйти</span></a>
            </li>
          <?php } ?>
        </ul>
      </div>

      <div class="user-city fr">
        Ваш город:
        <a href="#region-choice-popup" class="user-city--current js-overlay"><?php echo Yii::app()->location->getName();?></a>
        <?php /*?>
        <a href="#" class="user-city--current js-change-user-city region-choice-link"><?php echo Yii::app()->location->getName();?></a>
        <?php */?>
      </div>
    </div>
  </div>

  <div class="header--inner">
    <div class="wrapper level-1-paddings">
      <div class="header--block">
        <a href="#main-menu" class="header--menu-link js-menu-link"></a>

        <a href="<?php echo $this->createUrl('index/index')?>" rel="home" class="header--logo">Спортив</a>
      </div>

      <div class="header--block header--tagline">
        <div class="m3">Детство по-взрослому</div>
        <a href="https://clck.yandex.ru/redir/dtype=stred/pid=47/cid=2508/*https://market.yandex.ru/shop/98015/reviews" target="_blank">
          <img src="/i/ya-rating.png" alt="Яндекс.Маркет" />
        </a>
      </div>

      <div class="header--block text-center nowrap">
        <?php if( ViewHelper::contact() ) {?>
          <div class="header--phones">
            <?php foreach(ViewHelper::phones() as $phone) {?>
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <span class="phone-code"><?php echo $phone->value;?></span><?php echo $phone->description;?>
              </a>
            <?php }?>
          </div>
        <?php }?>

        <a href="#callback-popup" class="header--callback-link js-overlay"><span>Обратный<br>звонок</span></a>
      </div>

      <div class="header--right">
        <?php if( $this->id != 'basket' ) { ?>
          <div class="header--block header--links-block">
            <a href="<?php echo $this->createUrl('info/index', array('url' => 'services/delivery'))?>">Оплата и доставка</a>
            <a href="<?php echo $this->createUrl('contact/index')?>" class="contact-link">Адреса магазинов</a>
          </div>
        <?php } ?>

        <form class="header--block header--search" action="/search/" method="get">
          <?php
          $this->widget('SearchWidget', array(
            'inputOptions' => array(
              'class' => 'inp',
              'placeholder' => 'Я ищу...',
              'title' => 'Поиск товара...',
            )
          ));
          ?>
          <input type="submit" class="search-submit" />
        </form>

        <a href="<?php echo $this->createUrl('contact/index')?>" class="header--block header--mobile-contact-link"><span>Адреса магазинов</span></a>
        <a href="<?php echo $this->createUrl('search/index')?>" class="header--block header--search-link"></a>
        <a href="#phones-popup" class="header--block header--mobile-phone-link js-overlay"></a>
        <?php /*
        <span id="js-wrapper-seen-header">
          <a href="" class="header--block header--seen-link">
            <span class="counter">10</span>
          </a>
        </span>
        */ ?>
        <?php $this->renderPartial('/compare/_compare_header', $_data_);?>
        <span id="js-wrapper-fav-header">
          <a href="<?php echo $this->createUrl('favorite/index')?>" class="header--block header--fav-link">
            <span class="counter">2</span>
          </a>
        </span>

        <div class="popup phones-popup" id="phones-popup">
          <span class="popup--close js-popup-close"></span>

          <?php foreach(ViewHelper::phones() as $phone) {?>
            <div>
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <span class="phone-code"><?php echo $phone->value;?></span><?php echo $phone->description;?>
              </a>
            </div>
          <?php }?>
        </div>

        <?php $this->renderOverride('_basket_header');?>
      </div>
    </div>
  </div>
</header>

<?php $this->renderOverride('_partition_menu')?>
