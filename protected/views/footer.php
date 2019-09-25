<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="wrapper">
    <div class="footer__content">

      <div class="footer__column">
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
        <div class="footer__callback">
          <a class="js-overlay" href="#callback-popup">Обратный звонок</a>
        </div>
        <div class="footer__socials">
          <?php foreach (ViewHelper::socials() as $key => $social) {?>
            <a class="item item--<?php echo $social->description;?>" href="<?php echo $social->value;?>" target="_blank" rel="nofollow noopener">
            </a>
          <?php } ?>
        </div>
      </div>

      <div class="footer__column">
        <div class="footer-menu">
          <ul>
            <?php ViewHelper::menu($this->getMenuBuilder()->getTopMenu(['itemClass' => 'has-dropdown', 'wrapperClass' => 'wrapper']), [], ['menuWrapperTag' => false]) ?>
          </ul>
        </div>
      </div>

      <div class="footer__column">
        <div class="footer__worktime">
          <?php if( $workTime = ViewHelper::contact()->work_time ) {?>
            Режим работы:<br>
            <?php echo $workTime;?>
          <?php }?>
        </div>
      </div>

    </div>
  </div>

  <div class="wrapper">
    <div class="footer__copyright">
      <div class="footer__copyright-item">
        <?php echo $this->getCopyright('copyright');?>
      </div>
      <div class="footer__copyright-item footer__copyright-item--dev">
        <?php echo $this->getCopyright('shogo');?>
      </div>
    </div>
  </div>

  <div class="hidden">
    <?php foreach($this->counters as $counter) {?>
      <?php echo $counter?>
    <?php } ?>
  </div>
</footer>

<?php $this->renderPartial('/popups/popups'); ?>
