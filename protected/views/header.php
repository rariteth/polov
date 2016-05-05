<?php
/**
 * @var FController $this
 */
?>

<header class="header">
  <div class="header--top-stripe">
    <div class="wrapper level-1-paddings">
      <div class="menu horizontal-menu top-menu">
        <ul>
          <li class="active"><span>Велосипеды</span></li>
          <li><a href="">Фитнес</a></li>
          <li><a href="">Зимний спорт</a></li>
          <li><a href="">Активный отдых и туризм</a></li>
          <li class="auth-link"><a href="">Авторизация</a></li>
        </ul>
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