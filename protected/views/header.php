<?php
/**
 * @var FController $this
 */
?>

<header class="header">
  <div class="header--top-stripe">
    <div class="wrapper level-1-paddings group">
      <div class="menu horizontal-menu top-menu fl">
        <ul>
          <li class="active"><span>Велосипеды</span></li>
          <li><a href="">Фитнес</a></li>
          <li><a href="">Зимний спорт</a></li>
          <li><a href="">Активный отдых и туризм</a></li>
        </ul>
      </div>

      <div class="menu horizontal-menu top-menu fr">
        <ul>
          <li class="auth-link"><a href="">Авторизация</a></li>
        </ul>
      </div>

      <div class="user-city fr">
        Ваш город:
        <a href="#" class="user-city--current js-change-user-city">Москва</a>
      </div>
    </div>
  </div>

  <div class="header--inner">
    <div class="wrapper level-1-paddings">
      <div class="header--block text-center">
        <a href="#main-menu" class="header--menu-link js-menu-link"></a>

        <a href="<?php echo $this->createUrl('index/index')?>" rel="home" class="header--logo">Спортив</a>
      </div>

      <div class="header--block header--tagline">
        <span>Взрослые технологии<br />детских ощущений</span>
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

        <a href="#callback-popup" class="header--callback-link js-overlay"></a>
      </div>

      <div class="header--block header--right">
        <div class="header--links-block">
          <a href="">Оплата и доставка</a>
          <a href="">Адреса магазинов</a>
        </div>

        <a href="" class="header--search-link"></a>

        <a href="" class="header--compare-link"></a>

        <?php $this->renderPartial('/_basket_header');?>
      </div>
    </div>
  </div>
</header>

<div class="menu table-menu main-menu js-menu">
  <ul class="wrapper level-1-paddings">
    <li class="with-dropdown">
      <span>
        <a href="">Велосипеды</a>
        <ul class="dropdown menu">
          <li><a href="">Горные</a></li>
          <li><a href="">Городские</a></li>
          <li><a href="">Женские</a></li>
          <li><a href="">Детские/подростковые</a></li>
          <li><a href="">Универсальные</a></li>
          <li><a href="">Гоночные</a></li>
          <li><a href="">Складные</a></li>
          <li><a href="">Фэтбайки</a></li>
          <li><a href="">Уцененные велосипеды</a></li>
        </ul>
      </span>
    </li>
    <li><span><a href="">Экипировка</a></span></li>
    <li><span><a href="">Запчасти</a></span></li>
    <li><span><a href="">Аксессуары</a></span></li>
    <li><span><a href="">Услуги</a></span></li>
    <li><span><a href="">Бренды</a></span></li>
    <li><span><a href="">Акции и скидки</a></span></li>
    <li><span><a href="">Велосервис</a></span></li>
  </ul>
</div>

<?php /*

<!-- search -->
<div class="header--search">
  <form action="/search/" method="get" class="header--search fl">
    <?php
      $this->widget('SearchWidget', array(
        'htmlOptions' => array(
          'class' => 'inp',
          'placeholder' => 'Поиск...'
        )
      ));
    ?>
    <input type="submit" value="Найти">
  </form>
</div>

<!-- login/signup -->
<div class="header--auth">
  <?php if( Yii::app()->user->isGuest ) { ?>
    <a href="<?php echo $this->createUrl('user/login'); ?>">
      Вход
    </a>
    <a href="<?php echo $this->createUrl('user/registration') ?>">
      Регистрация
    </a>
  <?php } else { ?>
    <a href="<?php echo $this->createUrl('user/data'); ?>">
      <?php echo Yii::app()->user->name?>
    </a>
    <a href="<?php echo $this->createUrl('user/logout') ?>">
      Выйти
    </a>
  <?php }?>
</div>

*/ ?>