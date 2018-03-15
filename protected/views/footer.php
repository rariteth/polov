<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="wrapper">
    <div class="row">
      <div class="column column_3 column_sm-4">
        <div class="column--caption">Контакты</div>
        <?php if( ViewHelper::contact() ) {?>
          <div class="footer--contact">
            <?php $phones = ViewHelper::phones(); ?>
            <?php if( count($phones = ViewHelper::phones()) > 0 ) { ?>
              <p>
                <a href="tel:<?php echo $phones[0]->getClearPhone();?>">
                  <?php echo $phones[0]->value.' '.$phones[0]->description;?>
                </a>
              </p>
            <?php } ?>
            <p class="no-margin">
              <a class="js-overlay" href="#callback-popup">Заказать обратный звонок</a>
            </p>
            <?php $emails = ViewHelper::emails(); ?>
            <?php if( count($emails = ViewHelper::emails()) > 0 ) { ?>
              <p>
                <a href="mailto:<?php echo $emails[0]->value;?>">
                  <?php echo $emails[0]->value;?>
                </a>
              </p>
            <?php } ?>
            <p>
              <?php echo ViewHelper::contact()->address;?>
            </p>
            <p>&nbsp;</p>
            <p class="footer--socials">
              <?php foreach (ViewHelper::socials() as $key => $social) {?>
                <a class="sm-<?php echo $social->description;?>" href="<?php echo $social->value;?>" target="_blank">
                </a>
              <?php } ?>
            </p>
          </div>
        <?php } ?>
      </div>

      <?php // ViewHelper::menu($this->getMenuBuilder()->getMenu('bottom'))?>

      <div class="column column_6 column_md-5 column_sm-4 not-small-handheld">
        <div class="column--caption">Информация</div>
        <div class="row">
          <div class="column column_6">
            <nav class="footer--menu">
              <ul>
                <li><a href="">о магазине</a></li>
                <li><a href="">доставка и оплата</a></li>
                <li><a href="">полезное</a></li>
                <li><a href="">помощь</a></li>
                <li><a href="">публичная оферта</a></li>
              </ul>
            </nav>
          </div>
          <div class="column column_6">
            <nav class="footer--menu">
              <ul>
                <li><a href="">возврат и обмен</a></li>
                <li><a href="">отзывы</a></li>
                <li><a href="">оптовикам</a></li>
                <li><a href="">поставщикам</a></li>
                <li><a href="">карта сайта</a></li>
              </ul>
            </nav>
          </div>
        </div>
      </div>

      <div class="column column_3 column_md-4 column_sm-4 not-small-handheld">
        <div class="column--caption">Подписка на акции</div>
        <form class="footer--subscribe" action="/" method="post">
          <input class="inp" type="email" placeholder="Введите ваш email" />
          <input class="btn" type="submit" />
        </form>
        <div class="footer--subscribe-hint">
          Не пропускайте скидки и специальные<br>
          предложения. Подписывайтесь.
        </div>
        <div class="footer--payment-row">
          <div class="footer--group">
            <div class="footer--payment-row-caption">к оплате принимаются</div>
            <div class="footer--payment">
              <img src="/i/pay-mastercard-white.png" alt="MasterCard" />
              <img src="/i/pay-visa-white.png" alt="VISA" />
              <img src="/i/pay-cash-white.png" alt="Наличные" />
            </div>
          </div>
          <div class="footer--group">
            <div class="footer--payment-row-caption">наш рейтинг</div>
            <div class="footer--rating">

            </div>
          </div>
        </div>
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
      <div class="row">
        <div class="column column_9">
          <?php echo $this->getCopyright('copyright');?>
        </div>
        <div class="column column_3">
          <?php echo $this->getCopyright('shogo');?>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- popups -->
<?php $this->renderPartial('/popups/popups'); ?>
