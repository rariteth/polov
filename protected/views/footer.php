<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">

  <nav class="footer--menu">
    <?php // ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom'))?>

    <ul class="wrapper wide">
      <li><a href="#">Вино</a></li>
      <li><a href="#">Шампанское</a></li>
      <li><a href="#">Виски</a></li>
      <li><a href="#">Коньяк</a></li>
      <li><a href="#">Водка</a></li>
      <li><a href="#">Ром</a></li>
      <li><a href="#">Джин</a></li>
      <li><a href="#">Граппа</a></li>
      <li><a href="#">Ликер</a></li>
      <li><a href="#">Пиво</a></li>
      <li><a href="#">Текила</a></li>
      <li><a href="#">Арманьяк</a></li>
      <li><a href="#">Бокалы</a></li>
      <li><a href="#">Все товары</a></li>
      <li><a href="#">Со скидкой</a></li>
    </ul>
  </nav>

  <div class="footer--inner">
    <div class="wrapper wide">
      <a class="footer--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
        KupimVamVino
      </a>

      <div class="group footer--phones-group">
        <?php if( ViewHelper::contact() ) {?>
          <div class="footer--phones">
            <?php foreach(ViewHelper::phones() as $phone) {?>
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.$phone->description;?>
              </a>
            <?php } ?>
          </div>
        <?php } ?>

        <div class="footer--worktime">
          <?php if( $workTime = ViewHelper::contact()->notice ) {?>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      </div>

      <?php /*
      <div class="footer--socials">
        <div class="footer-socials--caption">Присоединяйтесь</div>

        <div class="footer-socials--list">
          <a href="" target="_blank" class="sm-fb"></a>
          <a href="" target="_blank" class="sm-vk"></a>
          <a href="" target="_blank" class="sm-inst"></a>
          <a href="" target="_blank" class="sm-ok"></a>
          <a href="" target="_blank" class="sm-gplus"></a>
          <a href="" target="_blank" class="sm-twit"></a>
        </div>
      </div>
      */ ?>

      <div class="group footer--address-group">
        <div class="footer--address">
          <?php if( ViewHelper::contact() ) {?>
            <?php echo ViewHelper::contact()->address;?>
          <?php } ?>
        </div>

        <div class="footer--mail">
          <a href="mailto:kupim@vamvino.com">kupim@vamvino.com</a>
        </div>
      </div>
    </div>
  </div>

  <div class="footer--copyright-line">
    <div class="wrapper wide">
      <div class="footer--shogo-copyright">
        <?php echo $this->getCopyright('shogo');?>
      </div>

      <?php /*
      <a href="<?php echo $this->createUrl('link/index')?>" class="footer--link">Ресурсы по теме</a>
      */ ?>

      <div class="footer--copyright">
        <?php echo $this->getCopyright('copyright');?>
      </div>

      <div class="footer--pay">
        <a href="#"><img src="/i/pay-visa.png" alt="" /></a>
        <a href="#"><img src="/i/pay-mastercard.png" alt="" /></a>
        <a href="#"><img src="/i/pay-maestro.png" alt="" /></a>
        <a href="#"><img src="/i/pay-paypal.png" alt="" /></a>
      </div>
    </div>
  </div>

  <div class="footer--counters">
    <?php foreach($this->counters as $counter) {?>
      <?php echo $counter?>
    <?php } ?>
  </div>
</footer>

<!-- popups -->
<?php $this->renderPartial('/popups/popups'); ?>