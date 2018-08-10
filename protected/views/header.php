<?php
/**
 * @var FController $this
 */
?>

<?php /* data-storage-id должен изменяться при смене контента баннера
         на случай, если пользователь скрыл блок с информацией,
         после чего на сайте вывесили новый блок
       */ ?>
<div class="pre-header js-pre-header" data-storage-id="1">
  <div class="pre-header--flex-container">
    <div class="pre-header--content">
      <button class="pre-header--close js-close-pre-header"></button>
      <?php echo $this->textBlockRegister('Социальная миссия проекта Обойма', '
      <p>
        Социальная миссия проекта Обойма – информировать вас о лучших предложениях и ценах на качественную  продукцию!
      </p>
      ')?>
    </div>
  </div>
</div>

<header class="header">
  <div class="wrapper">
    <a class="mobile-menu-link not-desktop js-toggle-mobile-menu" href="#mobile-menu"><span class="bars"></span></a>

    <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
      Обойма
    </a>

    <div class="header--content">
      <?php if( ViewHelper::contact() ) {?>
        <div class="header--phones">
          <?php foreach(ViewHelper::phones() as $phone) {?>
            <div class="item">
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.' '.$phone->description;?>
              </a>
            </div>
          <?php }?>
        </div>

        <div class="header--group">
          <div class="header--worktime only-desktop">
            <?php if( $workTime = ViewHelper::contact()->notice ) {?>
              <?php echo $workTime;?>
            <?php }?>
          </div>

          <a class="header--callback-link js-overlay not-mobile" href="#callback-popup">Обратный звонок</a>
        </div>

        <div class="header--group only-desktop">
          <a class="header--address-link" href="<?php echo $this->createUrl('contact/index')?>">Адрес шоу-рума</a>

          <div class="header--link-with-dropdown">
            <a class="header--info-link">Покупателям</a>
            <?php echo ViewHelper::menu($this->getMenuBuilder()->getMenu('for_byers'), [], ['htmlOptions' => ['class' => 'dropdown']])?>
          </div>
        </div>
      <?php }?>

      <div class="header--group only-desktop">
        <?php if (Yii::app()->user->isGuest) { ?>
          <a class="header--profile-link" href="<?php echo $this->createUrl('user/login') ?>">Вход</a>
        <?php } else { ?>
          <a class="header--profile-link" href="<?php echo $this->createUrl('userProfile/historyOrders') ?>"><?php echo Yii::app()->user->name ?></a>
          <a class="header--logout-link" href="<?php echo $this->createUrl('user/logout') ?>">Выход</a>
        <?php } ?>
      </div>

      <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="header--search not-mobile">
        <?php
          $this->widget('SearchWidget', array(
            'value' => $this->id === 'search' && isset($this->query) ? $this->query : '',
            'inputOptions' => array(
              'class' => 'inp',
              'placeholder' => 'Поиск по сайту',
            )
          ));
        ?>
        <input class="btn" type="submit" value="Найти">
      </form>
    </div>

    <?php $this->renderPartial('/_menu', $_data_);?>

    <div class="header--basket-block">
      <?php $this->renderPartial('/_basket_header');?>

      <?php $this->renderPartial('/_favorite_header', $_data_);?>
    </div>
  </div>
</header>

<?php $this->renderPartial('/_mobile-menu', $_data_);?>
