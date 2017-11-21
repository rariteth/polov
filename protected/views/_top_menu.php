<?php
/**
 * @var FController $this
 * @var array $_data_
 */
?>
<nav class="header--menu only-desktop">
  <?php $this->renderPartial('/menu/_structure_menu', $_data_);?>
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
        <li class="clients-item"><a href="<?php echo $this->createUrl('info/index', ['url' => 'how_buy'])?>">Как купить?</a></li>
        <li class="info-item">
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'about']) ?>">О компании</a>
        </li>
        <?php /*
        <li class="clients-item"><a href="<?php echo $this->createUrl('info/index', ['url' => 'clients'])?>">Покупателям</a></li>
        */ ?>
        <li class="suppliers-item">
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'suppliers']) ?>">Поставщикам</a>
        </li>
        <li class="partners-item">
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'partners']) ?>">Партнерам</a>
        </li>
        <li class="offer-item">
          <a href="<?php echo $this->createUrl('info/index', ['url' => 'offer']) ?>">Корпоративные предложения</a>
        </li>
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
