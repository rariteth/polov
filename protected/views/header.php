<?php
/**
 * @var FController $this
 */
?>

<header class="header">
  <div class="wrapper">
    <a class="mobile-menu-link not-desktop js-toggle-mobile-menu" href="#mobile-menu"><span class="bars"></span></a>

    <a class="header__logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
      Argilla
    </a>

    <?php if( ViewHelper::contact() ) {?>
      <div class="header__phones">
        <?php foreach(ViewHelper::phones() as $phone) {?>
          <div class="item">
            <a href="tel:<?php echo $phone->getClearPhone();?>">
              <?php echo $phone->value.' '.$phone->description;?>
            </a>
          </div>
        <?php }?>
      </div>

      <a class="header__callback js-overlay" href="#callback-popup">Обратный звонок</a>

      <div class="header__worktime">
        <?php if( $workTime = ViewHelper::contact()->work_time ) {?>
          <?php echo $workTime;?>
        <?php }?>
      </div>
    <?php }?>

    <?php $this->renderPartial('/_menu', $_data_);?>

    <div class="header__auth">
      <?php if (Yii::app()->user->isGuest) { ?>
        <a class="header__profile-link" href="<?php echo $this->createUrl('user/login') ?>">Вход</a>
      <?php } else { ?>
        <a class="header__profile-link" href="<?php echo $this->createUrl('userProfile/historyOrders') ?>"><?php echo Yii::app()->user->name ?></a>
        <a class="header__logout-link" href="<?php echo $this->createUrl('user/logout') ?>">Выход</a>
      <?php } ?>
    </div>

    <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="header__search">
      <?php
        $this->widget('SearchWidget', array(
          'value' => $this->id === 'search' && isset($query) ? $query : '',
          'inputOptions' => array(
            'class' => 'inp',
            'placeholder' => 'Поиск по сайту',
          )
        ));
      ?>
      <input class="btn" type="submit" value="Найти">
    </form>

    <div class="header__basket-block">
      <?php $this->renderPartial('/_basket_header');?>

      <?php $this->renderPartial('/_favorite_header', $_data_);?>
    </div>
  </div>
</header>

<?php // $this->renderPartial('/_mobile-menu', $_data_);?>
