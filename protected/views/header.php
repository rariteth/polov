<?php
/**
 * @var FController $this
 */
?>

<header class="header">
  <div class="header--top-stripe">
    <div class="wrapper level-1-paddings group">

      <?php if( $this->id != 'index' ) { ?>
        <div class="menu horizontal-menu top-menu fl">
          <?php $this->widget('FMenu', array(
            'items' => $this->getMenuBuilder()->getPartitionsMenu(),
            'submenuHtmlOptions' => array('class' => 'dropdown')
          ))?>
        </div>
      <?php } ?>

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
      <div class="header--block">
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
          <a href="<?php echo $this->createUrl('info/index', array('url' => 'delivery'))?>">Оплата и доставка</a>
          <a href="<?php echo $this->createUrl('contact/index')?>">Адреса магазинов</a>
        </div>

        <a href="<?php echo $this->createUrl('search/index')?>" class="header--search-link"></a>
        <a href="" class="header--compare-link"></a>

        <?php $this->renderOverride('_basket_header');?>
      </div>
    </div>
  </div>
</header>

<?php if( $items = $this->getPartitionMenu() ) { ?>
<div class="menu table-menu main-menu js-menu<?php echo count($items) < 4 ? ' short-menu' : ''?>" id="main-menu">
  <?php $this->widget('FMenu', array(
    'items' => $items,
    'htmlOptions' => array('class' => 'wrapper level-1-paddings'),
    'itemWrapperTag' => 'span',
    'submenuHtmlOptions' => array('class' => 'dropdown menu'),
  ))?>
</div>
<?php } ?>