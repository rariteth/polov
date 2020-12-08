<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="wrapper">
    <div class="footer__content">
      <div class="footer__column footer__column--address">
        <div class="footer__address">
          <?php echo ViewHelper::contact()->address;?>
        </div>
        <div class="footer__phones">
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
        <div class="footer__email">
          <?php $emails = ViewHelper::emails(); ?>
          <?php if( count($emails) > 0 ) { ?>
            <?php foreach ($emails as $key => $phone) {?>
              <p class="item">
                <a href="mailto:<?php echo $phone->getClearPhone();?>">
                  <?php echo $phone->value;?>
                </a>
              </p>
            <?php } ?>
          <?php } ?>
        </div>
        <div class="footer__socials">
          <?php foreach (ViewHelper::socials() as $key => $social) {?>
            <a class="item item--<?php echo $social->description;?>" href="<?php echo $social->value;?>" target="_blank" rel="nofollow noopener">
            </a>
          <?php } ?>
        </div>
      </div>

      <div class="footer__column footer__column--menu">
        <div class="footer-menu">
            <?php ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom')) ?>
        </div>
        <div><a class="footer__policy-link" href="/politika_konfidencialnosti/">Политика конфиденциальности</a></div>
        <div><a class="footer__policy-link" href="/publichnaya_oferta/">Публичная оферта</a></div>
      </div>

    </div>

    <div class="footer__copyright">
      <div class="footer__copyright-item footer__copyright-item--company">
        <?php echo $this->getCopyright('copyright');?>
      </div>
      <div class="footer__copyright-item footer__copyright-item--dev">
        <?php echo $this->getCopyright('shogo');?>
      </div>
    </div>
  </div>
</footer>

<?php $this->renderPartial('/popups/popups'); ?>
