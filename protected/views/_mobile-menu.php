
<div class="mobile-menu js-menu" id="mobile-menu">
  <span id="js-wrapper-favorite-mobile" class="only-small-mobile">
    <?php if( $this->favorite->isEmpty() ) {?>
      <a class="header--favorites" href="<?php echo $this->createUrl('favorite/index')?>"></a>
    <?php } else {?>
      <a class="header--favorites is-filled" href="<?php echo $this->createUrl('favorite/index')?>"><span class="header--favorites-counter"><?php echo $this->favorite->countAmount()?></span></a>
    <?php }?>
  </span>
  <div class="mobile-menu--auth">
    <?php if (Yii::app()->user->isGuest) { ?>
      <a class="mobile-menu--profile-link" href="<?php echo $this->createUrl('user/login') ?>">Вход с паролем</a>
    <?php } else { ?>
      <a class="mobile-menu--profile-link" href="<?php echo $this->createUrl('userProfile/historyOrders') ?>"><?php echo Yii::app()->user->name ?></a>
      <a class="mobile-menu--logout-link" href="<?php echo $this->createUrl('user/logout') ?>">Выход</a>
    <?php } ?>
  </div>
  <ul>
    <li class="has-dropdown">
      <a href="#">Каталог обоев <span class="toggler js-toggle-menu-item"></span></a>
      <ul class="dropdown">
        <li class="has-dropdown">
          <a class="dropdown--caption">Помещение</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogRoomMenu()) ?>
        </li>
        <li class="has-dropdown">
          <a class="dropdown--caption">Вид</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogVidMenu()) ?>
        </li>
        <li class="has-dropdown">
          <a class="dropdown--caption">Цена</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogPriceMenu()) ?>
        </li>
        <li class="has-dropdown mobile-menu--colors">
          <a class="dropdown--caption">Цвет</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogColorMenu()) ?>
        </li>
        <li class="has-dropdown">
          <a class="dropdown--caption">Популярные рисунки</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogPictureMenu()) ?>
        </li>
        <li class="has-dropdown dropdown--column_multicolumn">
          <a class="dropdown--caption">Популярные бренды</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getCatalogBrandsMenu()) ?>
          <div class="dropdown--catalogue-link">
            <a href="<?php echo $this->createUrl('product/partition', ['partition' => 'oboi']) ?>"><span>Показать все обои<br> (около 50 000 артикулов)</span></a>
          </div>
        </li>
      </ul>
    </li>
    <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu(), [], ['menuWrapperTag' => false]) ?>
  </ul>
  <div class="mobile-menu--footer">
    <div class="mobile-menu--worktime">
      Режим работы
      <?php if( $workTime = ViewHelper::contact()->notice ) {?>
        <?php echo $workTime;?>
      <?php }?>
    </div>

    <div class="mobile-menu--clients">
      <ul>
        <li class="has-dropdown">
          <a>Покупателям</a>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getMenu('for_byers'), [], ['htmlOptions' => ['class' => 'dropdown']])?>
      </ul>
    </div>
  </div>
</div>


<?php if (false) {?>
<div class="mobile-menu" id="mobile-menu">

  <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu(), [], [
    'submenuHtmlOptions' => ['class' => 'dropdown dropdown_first-level'],
    'htmlOptions' => ['class' => 'menu js-menu'],
  ])?>

  <?php /* ?>
  <div class="mobile-menu--city-container">
    <a class="mobile-menu--city js-header-city" href="#city-popup">Москва</a>
  </div>
  <?php */ ?>

  <ul class="info-menu">
    <li><a href="<?php echo $this->createUrl('info/index', ['url' => 'delivery'])?>">Доставка и оплата</a></li>
    <li class="has-dropdown">
      <a>Покупателям</a>
      <ul class="dropdown">
        <?php foreach($this->getMenuBuilder()->getMenu('buyers') as $item) { ?>
          <li><a href="<?php echo $item->getUrl()?>" title=""><?php echo $item->getLabel()?></a></li>
        <?php } ?>
      </ul>
    </li>
  </ul>

  <footer class="mobile-menu--footer">
    <?php if( ViewHelper::contact() ) {?>
      <div class="mobile-menu--phones">
        <?php foreach(ViewHelper::phones() as $phone) {?>
          <div class="item">
            <a href="tel:<?php echo $phone->getClearPhone();?>">
              <?php echo $phone->value.' '.$phone->description;?>
            </a>
          </div>
        <?php }?>

        <a href="#callback-popup" class="js-overlay">Заказать звонок</a>
      </div>

      <div class="mobile-menu--worktime">
        <?php if( $workTime = ViewHelper::contact()->notice ) {?>
          <?php echo $workTime;?>
        <?php }?>
      </div>
    <?php }?>
  </footer>
</div>
<?php } ?>
