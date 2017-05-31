<?php
/**
 * @var FController $this
 */
?>
<nav class="header--menu only-desktop">
  <?php $this->widget('FMenu', array('items' => $this->getMenuBuilder()->getTopMenu(), 'htmlOptions' => ['class' => 'wrapper']))?>
</nav>

  <div class="mobile-menu not-desktop" id="mobile-menu">
    <div class="mobile-menu--close js-toggle-menu"></div>
    <div class="catalogue-menu js-menu">
      <ul>
        <?php foreach($this->getMenuBuilder()->getTopMenu() as $item) {?>
          <li <?php echo !empty($item['mobileClass']) ? 'class="'.$item['mobileClass'].'"' : ''?>><a href="<?php echo !empty($item['url']) ? CHtml::normalizeUrl($item['url']) : ''?>"><?php echo $item['label']?></a></li>
        <?php }?>
      </ul>
    </div>

    <div class="service-menu">
      <ul>
        <li class="search-item"><a href="<?php echo $this->createUrl('search/index')?>">Поиск по сайту</a></li>
        <li class="blog-item"><a href="<?php echo $this->createUrl('info/index', ['url' => 'blog'])?>">Блог</a></li>
        <li class="info-item"><a href="<?php echo $this->createUrl('info/index', ['url' => 'how_buy'])?>">Как купить?</a></li>
        <li class="clients-item"><a href="<?php echo $this->createUrl('info/index', ['url' => 'clients'])?>">Покупателям</a></li>
        <li class="fav-item" id="js-favorite-mobile-counter"><a href="<?php echo $this->createUrl('favorite/index')?>">Избранное <span class="counter">(<?php echo $this->favorite->countAmount()?>)</span></a></li>
        <li class="profile-item"><a href="<?php echo $this->createUrl('user/login')?>">Личный кабинет</a></li>
      </ul>
    </div>

    <div class="mobile-menu--footer">
      <?php foreach(ViewHelper::phones() as $phone) {?>
        <div class="mobile-menu--phone">
          <a href="tel:<?php echo $phone->getClearPhone();?>">
            <?php echo $phone->value.' '.$phone->description;?>
          </a>
        </div>
      <?php }?>

      <?php if( $workTime = ViewHelper::contact()->notice ) {?>
        <div class="mobile-menu--worktime">
          <?php echo $workTime;?>
        </div>
      <?php }?>

      <?php /*
      <div class="mobile-menu--socials-caption">Присоединяйтесь:</div>
      <div class="mobile-menu--socials">
        <a href="" target="_blank" class="sm-fb"></a>
        <a href="" target="_blank" class="sm-vk"></a>
        <a href="" target="_blank" class="sm-inst"></a>
        <a href="" target="_blank" class="sm-ok"></a>
        <a href="" target="_blank" class="sm-gplus"></a>
        <a href="" target="_blank" class="sm-twit"></a>
      </div>
      */ ?>
    </div>
  </div>

<?php /*
<div class="mobile-menu not-desktop" id="mobile-menu">
  <div class="mobile-menu--close js-toggle-menu"></div>
  <div class="catalogue-menu js-menu">
    <ul>
      <li class="has-dropdown">
        <a href="">Вино <span class="toggler"></span></a>
        <ul class="dropdown">
          <li>
            <span>Цвет</span>
            <ul>
              <li><a href="">Красное</a></li>
              <li><a href="">Розовое</a></li>
              <li><a href="">Белое</a></li>
            </ul>
          </li>
          <li>
            <span>Содержание сахара</span>
            <ul>
              <li><a href="">Сухое</a></li>
              <li><a href="">Полусухое</a></li>
              <li><a href="">Полусладкое</a></li>
              <li><a href="">Сладкое</a></li>
            </ul>
          </li>
          <li>
            <span>Цена <a href="">Указать точно</a></span>
            <ul>
              <li><a href="">500 - 1 000 руб.</a></li>
              <li><a href="">1 000 - 1 500 руб.</a></li>
              <li><a href="">1 500 - 3 000 руб.</a></li>
              <li><a href="">3 000 - 5 000 руб.</a></li>
              <li><a href="">5 000 - 15 000 руб.</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Регион <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Срочная доставка <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Объем <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Год урожая <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Сочетания <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Сорт винограда <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Тип вина <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Рейтинг Wine Spectator <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Рейтинг Robert Parker <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
          <li class="js-section-toggler is-collapsed">
            <span>Все рейтинги <span class="section-toggler"></span></span>
            <ul>
              <li><a href="">Опция 1</a></li>
              <li><a href="">Опция 2</a></li>
            </ul>
          </li>
        </ul>
      </li>
      <li><a href="">Пиво</a></li>
      <li><a href="">Шампанское</a></li>
      <li><a href="">Виски</a></li>
      <li><a href="">Текила</a></li>
      <li><a href="">Коньяк</a></li>
      <li><a href="">Арманьяк</a></li>
      <li><a href="">Водка</a></li>
      <li><a href="">Бокалы</a></li>
      <li><a href="">Ром</a></li>
      <li><a href="">Наборы</a></li>
      <li><a href="">Джин</a></li>
      <li><a href="">Шоколад</a></li>
      <li><a href="">Граппа</a></li>
      <li><a href="">Деликатесы</a></li>
      <li><a href="">Ликер</a></li>
      <li class="bb"><a href="">Все товары</a></li>
      <li class="bb"><a href="">Со скидкой</a></li>
    </ul>
  </div>

  <div class="service-menu">
    <ul>
      <li class="blog-item"><a href="">Блог</a></li>
      <li class="info-item"><a href="">Как купить?</a></li>
      <li class="clients-item"><a href="">Покупателям</a></li>
      <li class="fav-item"><a href="">Избранное (0)</a></li>
      <li class="profile-item"><a href="">Личный кабинет</a></li>
    </ul>
  </div>

  <div class="mobile-menu--footer">
    <?php foreach(ViewHelper::phones() as $phone) {?>
      <div class="mobile-menu--phone">
        <a href="tel:<?php echo $phone->getClearPhone();?>">
          <?php echo $phone->value.' '.$phone->description;?>
        </a>
      </div>
    <?php }?>

    <?php if( $workTime = ViewHelper::contact()->notice ) {?>
      <div class="mobile-menu--worktime">
        <?php echo $workTime;?>
      </div>
    <?php }?>

    <div class="mobile-menu--socials-caption">Присоединяйтесь:</div>
    <div class="mobile-menu--socials">
      <a href="" target="_blank" class="sm-fb"></a>
      <a href="" target="_blank" class="sm-vk"></a>
      <a href="" target="_blank" class="sm-inst"></a>
      <a href="" target="_blank" class="sm-ok"></a>
      <a href="" target="_blank" class="sm-gplus"></a>
      <a href="" target="_blank" class="sm-twit"></a>
    </div>
  </div>
</div>
 */?>