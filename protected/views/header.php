<?php
/**
 * @var FController $this
 */
?>

<header class="header row row_equal-heights">
  <button class="header--mobile-menu-trigger js-toggle-mobile-menu"><div class="bars"></div></button>

  <div class="column column_2 header--logo-column">
    <a class="header--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
      Про Уют
    </a>
    <div class="header--slogan">профессиональный подход<br> к созданию уюта</div>
  </div>
  <div class="column column_8 column_xl-10">
    <div class="header--line header--line_1">
      <a href="#callback-popup" class="header--callback-link js-overlay">Обратный<br> звонок</a>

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

        <div class="header--worktime">
          <?php if( $workTime = ViewHelper::contact()->notice ) {?>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      <?php }?>

      <a class="header--link" href="<?php echo $this->createUrl('info/index', ['url' => 'payment_and_delivery'])?>">Доставка и оплата</a>

      <div class="header--link-with-dropdown">
        <a class="header--link">Покупателям</a>
          <ul class="dropdown">
            <?php foreach($this->getMenuBuilder()->getMenu('buyers') as $item) { ?>
              <li><a href="<?php echo $item->getUrl()?>" title=""><?php echo $item->getLabel()?></a></li>
            <?php } ?>
          </ul>
      </div>

      <?php $this->renderPartial('/_location', $_data_);?>
    </div>

    <?php $this->renderPartial('/_menu', $_data_);?>

    <div class="header--line header--line_3">
      <form action="<?php echo $this->createUrl('search/index')?>" method="get" class="header--search">
        <?php
          $this->widget('SearchWidget', array(
            'value' => $this->id === 'search' && isset($this->query) ? $this->query : '',
            'inputOptions' => array(
              'class' => 'inp',
              'placeholder' => 'поиск по каталогу / у нас более 20 000 тысяч товаров',
            )
          ));
        ?>
        <input class="btn" type="submit" value="Найти">
      </form>

      <?php /*
      <a class="header--favorites" href="">Избранное</a>
      */ ?>

      <?php /*
      <a class="header--favorites is-filled" href=""><span class="header--favorites-counter">10</span>Избранное</a>
      */ ?>

      <?php $this->renderPartial('/_basket_header');?>
    </div>
  </div>
</header>

<?php $this->renderPartial('/_mobile-menu');?>