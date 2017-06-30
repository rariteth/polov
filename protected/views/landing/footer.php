<?php
/**
 * @var LandingController $this
 */
?>

<footer class="footer">
  <div class="footer--inner">
    <div class="wrapper wide">
      <a class="footer--logo" href="<?php echo $this->getMainUrl()?>" rel="home">
        KupimVamVino
      </a>

      <div class="group footer--phones-group">
        <?php if( ViewHelper::contact() ) {?>
          <div class="footer--phones">
            <?php foreach(ViewHelper::phones() as $phone) {?>
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.$phone->description;?>
              </a><br>
            <?php } ?>
          </div>
        <?php } ?>

        <div class="footer--worktime">
          <?php if( $workTime = ViewHelper::contact()->notice ) {?>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      </div>

      <div class="footer--disclaimer">
        <p>
          Контент сайта предназначен для лиц старше 18-ти лет
        </p>
        <p>
          Предоставляя kupimvamvino.ru свои контактные данные,<br>
          Вы подтверждаете свое совершеннолетие.
        </p>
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
        <div class="m5">
          <a href="#callback-popup" class="header--callback-link js-overlay" style="padding-top: 10px; padding-bottom: 10px">Обратный звонок</a>

          <?php if( $email = Arr::get(ViewHelper::contact()->getFields('emails'), 0) ) {?>
            <div class="footer--mail">
              <a href="mailto:<?php echo $email;?>"><?php echo $email;?></a>
            </div>
          <?php } ?>
        </div>

        <?php /* if( ViewHelper::contact() ) {?>
          <?php echo ViewHelper::contact()->address;?>
        <?php } */ ?>

        <div>
          <a href="/polzovatelskoe_soglashenie/">Пользовательское соглашение</a>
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

      <?php /*
      <div class="footer--pay">
        <img src="/i/pay-visa.png" alt="" />
        <img src="/i/pay-mastercard.png" alt="" />
        <img src="/i/pay-maestro.png" alt="" />
        <img src="/i/pay-paypal.png" alt="" />
      </div>
      */ ?>
    </div>
  </div>

  <div class="footer--counters">
    <?php foreach($this->counters as $counter) {?>
      <?php echo $counter?>
    <?php } ?>


    <script type="text/javascript">
      /* <![CDATA[ */
      var google_conversion_id = 848113596;
      var google_custom_params = window.google_tag_params;
      var google_remarketing_only = true;
      /* ]]> */
    </script>
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
    </script>
    <noscript>
      <div style="display:inline;">
        <img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/848113596/?guid=ON&amp;script=0"/>
      </div>
    </noscript>
  </div>
</footer>

<!-- popups -->
<?php $this->renderPartial('/popups/popups'); ?>