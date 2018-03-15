<?php
/**
 * @var FController $this
 */
?>
<?php //Yii::app()->clientScript->registerScriptFile('js/src/vendor/argilla.js')?>
<?php //Yii::app()->clientScript->registerScriptFile('js/src/vendor/argilla.dom.js')?>
<?php //Yii::app()->clientScript->registerScriptFile('js/src/vendor/argilla.event.js')?>
<?php //Yii::app()->clientScript->registerScriptFile('js/src/event-listeners.js')?>
<?php //Yii::app()->clientScript->registerScriptFile('js/src/tag-manager.js')?>

<footer class="footer">

  <?php if( !Yii::app()->user->isGuest && !empty(Yii::app()->user->profile->score) ) {?>
    <div class="footer--bonuses">
      <div class="wrapper wide">
        <div class="inner">
          <div class="bonuses">
            <span class="bonuses--value"><?php echo Yii::app()->user->profile->score;?></span>
            Всего бонусных баллов
          </div>
          <?php $burnOffDate = DateTime::createFromFormat('Y-m-d', Yii::app()->user->profile->date_burn_score)?>
          <?php if( !empty(Yii::app()->user->profile->score) && $burnOffDate->getTimestamp() > (new DateTime())->getTimestamp() ) {?>
            Внимание, <?php echo $burnOffDate->format('d.m.Y');?> у вас сгорит <?php echo Yii::app()->user->profile->score;?> <?php echo Utils::plural(Yii::app()->user->profile->score, 'балл,балла,баллов');?>.<span class="not-small-mobile"> Не упустите выгоду, потратьте свои баллы</span>
            <a href="#bonuses--hint" data-ajax-url="popup/_bonuses" class="product-card--hint js-ajax-overlay"></a>
          <?php }?>
        </div>
      </div>
    </div>
  <?php }?>

  <nav class="footer--menu">
    <?php // ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom'))?>

    <ul class="wrapper wide">

      <?php foreach($this->getMenuBuilder()->getTopMenu() as $item) {?>
        <li><a href="<?php echo !empty($item['url']) ? CHtml::normalizeUrl($item['url']) : ''?>"><?php echo $item['label']?></a></li>
      <?php }?>
    </ul>
  </nav>

  <div class="footer--inner">
    <div class="wrapper wide">
      <a class="footer--logo" href="<?php echo $this->createUrl('index/index')?>" rel="home">
        KupimVamVino
      </a>

      <div class="group footer--phones-group">
        <?php if( ViewHelper::contact() && ($phones = ViewHelper::phones()) && !empty($phones) ) {?>
          <?php foreach($phones as $phone) {?>
            <div class="footer--phones">
              <?php $phone->renderPhone();?><br>
          </div>
          <?php } ?>
        <?php } ?>

        <?php if( $workTime = ViewHelper::contact()->notice ) {?>
        <div class="footer--worktime">
            <?php echo $workTime;?>
        </div>
        <?php }?>
      </div>

      <div class="footer--disclaimer">
        <!--noindex-->
        <p>
          Контент сайта предназначен для лиц старше 18-ти лет
        </p>
        <p>
          Предоставляя kupimvamvino.ru свои контактные данные,<br>
          Вы подтверждаете свое совершеннолетие.
        </p>
        <!--/noindex-->
      </div>

      <div class="footer--socials">
        <div class="footer-socials--caption">Присоединяйтесь</div>

        <div class="footer-socials--list">
          <a href="https://vk.com/kupimvamvino" target="_blank" class="sm-vk"></a>
          <a href="https://www.facebook.com/kupimvamvino/" target="_blank" class="sm-fb"></a>
          <a href="https://www.instagram.com/kupimvamvino/" target="_blank" class="sm-inst"></a>
          <?php /*
          <a href="" target="_blank" class="sm-ok"></a>
          <a href="" target="_blank" class="sm-gplus"></a>
          <a href="" target="_blank" class="sm-twit"></a>
          */ ?>
        </div>
      </div>

      <div class="group footer--address-group">
        <div class="m5">
          <a href="<?php echo $this->createUrl('contact/index')?>" class="footer--address">Контакты</a>

          <?php if( $email =ViewHelper::contact()->getField('emails') ) {?>
            <div class="footer--mail">
              <?php echo $email->renderEmail();?>
            </div>
          <?php } ?>
        </div>

        <div>
          <a href="/politika_konfidencialnosti/">Пользовательское соглашение</a>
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
        <img src="/i/pay-visa.png" alt="" />
        <img src="/i/pay-mastercard.png" alt="" />
        <img src="/i/pay-maestro.png" alt="" />
        <img src="/i/pay-paypal.png" alt="" />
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