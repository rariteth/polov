<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="wrapper">
    <div class="footer--content">
      <div class="footer--column footer--column_justify">
        <div class="footer--group footer--group_phones">
          <div class="footer--phones">
            <?php $phones = ViewHelper::phones(); ?>
            <?php if( count($phones) > 0 ) { ?>
              <?php foreach ($phones as $key => $phone) {?>
                <p class="item">
                  <a href="tel:<?php echo $phone->getClearPhone();?>">
                    <?php echo $phone->value.' '.$phone->description;?>
                  </a>
                </p>
              <?php } ?>
            <?php } ?>
          </div>
          <div class="footer--callback">
            <a class="js-overlay" href="#callback-popup">Обратный звонок</a>
          </div>
        </div>
        <div class="footer--socials">
          <?php foreach (ViewHelper::socials() as $key => $social) {?>
            <a class="item item_<?php echo $social->description;?>" href="<?php echo $social->value;?>" target="_blank">
            </a>
          <?php } ?>
        </div>
      </div>

      <div class="footer--column footer--column_middle not-mobile">
        <div class="footer--address">
          <?php echo ViewHelper::contact()->address;?>
        </div>
        <div class="footer--worktime">
          <?php if( $workTime = ViewHelper::contact()->work_time ) {?>
            Режим работы:<br>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      </div>

      <div class="footer--column footer--column_menu">
        <div class="footer--menu">
          <?php /*
          <ul>
            <li><a href="">Каталог обоев</a></li>
            <li><a href="">Оплата и доставка</a></li>
            <li><a href="">О компании</a></li>
            <li><a href="">Контакты</a></li>
            <li><a href="">Возврат товара</a></li>
          </ul>
          */ ?>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom2')) ?>
        </div>
      </div>

      <div class="footer--column not-mobile">
        <div class="footer--menu footer--menu_payment">
          <?php /*
          <ul>
            <li><a href="">Способы оплаты</a></li>
            <li><a href="">Банковские карты</a></li>
            <li><a href="">Наличный расчет</a></li>
            <li><a href="">Банковский перевод</a></li>
          </ul>
          */ ?>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom_payment')) ?>
        </div>

        <div class="footer--menu footer--menu_delivery">
          <?php /*
          <ul>
            <li><a href="">Доставка</a></li>
            <li><a href="">Самовывоз</a></li>
            <li><a href="">Курьерская доставка по Москве</a></li>
            <li><a href="">ТК ПЭК</a></li>
            <li><a href="">СДЭК</a></li>
            <li><a href="">ЖелДорЭкспедиция</a></li>
            <li><a href="">ТК Энергия</a></li>
          </ul>
          */ ?>
          <?php echo ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom_delivery')) ?>
        </div>
      </div>

      <div class="footer--column footer--column_rating">
        <a href="https://market.yandex.ru/shop/433293/reviews" target="_blank">
          <img src="/i/yamarket.png" alt="" />
        </a>
      </div>
    </div>

    <div class="hidden">
      <?php foreach($this->counters as $counter) {?>
        <?php echo $counter?>
      <?php } ?>
    </div>
  </div>

  <div class="footer--copyright">
    <div class="wrapper">
      <div class="footer--copyright-item">
        <?php echo $this->getCopyright('copyright');?>
      </div>
      <div class="footer--copyright-item">
        <?php echo $this->getCopyright('shogo');?>
      </div>
    </div>
  </div>
</footer>

<!-- popups -->
<?php $this->renderPartial('/popups/popups'); ?>
