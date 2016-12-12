<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="wrapper level-1-paddings footer--inner normal-m mobile-m0">
    <div class="footer--block">
      <div class="extended-m footer--logo-container">
        <a href="<?php echo $this->createUrl('index/index')?>" class="footer--logo"></a>

        <div class="footer--phones">
          <?php if( ViewHelper::contact() ) {?>
            <?php foreach(ViewHelper::phones() as $phone) {?>
              <a href="tel:<?php echo $phone->getClearPhone();?>">
                <?php echo $phone->value.$phone->description;?>
              </a>
            <?php } ?>
          <?php } ?>
        </div>
      </div>
      <form action="/search/" method="get" class="footer--search">
        <?php
          $this->widget('SearchWidget', array(
            'inputOptions' => array(
              'class' => 'inp'
            )
          ));
        ?>
      </form>
    </div>

    <div class="footer--block">
      <div class="inner">
        <div class="normal-m">
          <a href="#callback-popup" class="footer--callback-link js-overlay">Перезвоните мне</a>
        </div>
        <div class="menu vertical-menu footer-inline-menu">
          <ul>
            <li><a href="<?php echo $this->createUrl('info/index', array('url' => 'services/delivery'))?>">Оплата и доставка</a></li>
            <li><a href="<?php echo $this->createUrl('contact/index')?>">Адреса магазинов</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="footer--menu-line not-mobile">
      <div class="footer--block top-aligned footer--menu-block">
        <div class="inner">
          <div class="extended-m">
            <span class="footer--caption">О компании</span>
          </div>
          <div class="menu vertical-menu footer-inline-menu">
            <?php $this->widget('FMenu', array(
              'items' => $this->getMenuBuilder()->getMenu('footer_about'),
            ))?>
          </div>
        </div>
      </div>

      <div class="footer--block top-aligned footer--menu-block">
        <div class="inner">
          <div class="extended-m">
            <span class="footer--caption">Услуги</span>
          </div>
          <div class="menu vertical-menu footer-inline-menu">
            <?php $this->widget('FMenu', array(
              'items' => $this->getMenuBuilder()->getMenu('footer_services'),
            ))?>
          </div>
        </div>
      </div>

      <div class="only-mobile footer--menu-block">
        <a href="<?php echo $this->createUrl('user/login')?>" class="footer--caption green">Авторизация</a>
      </div>
    </div>

    <div class="footer--block top-aligned not-mobile">
      <?php echo $this->textBlockRegister('Принимаем к оплате')?>
    </div>
  </div>

  <div class="wrapper level-1-paddings s11 half-m gray not-mobile group" style="line-height: 2">
    <div class="footer--yamarket">
      <a href="https://clck.yandex.ru/redir/dtype=stred/pid=47/cid=2508/*https://market.yandex.ru/shop/98015/reviews"><img src="https://clck.yandex.ru/redir/dtype=stred/pid=47/cid=2507/*https://grade.market.yandex.ru/?id=98015&action=image&size=2" border="0" width="150" height="101" alt="Читайте отзывы покупателей и оценивайте качество магазина на Яндекс.Маркете" /></a>
    </div>
    <!--noindex-->
    <p>Вся представленная на сайте информация, касающаяся товаров и обслуживания, носит информационный характер и не является публичной офертой, определяемой положениями ст. 437 (2) ГК РФ.</p>
    <p>Использование сервисов сайта и все активные действия пользователя на сайте sportiv. ru регулируются пользовательским соглашением между посетителем сайта и ООО "Велотрек".</p>
    <p>При републикации ссылка на sportiv. ru обязательна.</p>
    <!--/noindex-->
    <p>ООО «Велотрек». Юр. адрес: 111024, г. Москва, ул. Авиамоторная, д. 50, стр. 2, помещ. XIV, к. 50. ОГРН 1147746545825</p>
  </div>

  <div class="main-menu only-mobile">
    <?php $this->widget('FMenu', array(
      'htmlOptions' => array('class' => 'mobile-categories-menu'),
      'items' => $this->getMenuBuilder()->getPartitionsMenu(),
      'submenuHtmlOptions' => array('class' => 'dropdown')
    ))?>
  </div>

  <div class="footer--menu-container no-overflow">
    <div class="wrapper group">
      <div class="menu horizontal-menu footer-menu">
        <?php $this->widget('FMenu', array(
          'items' => $this->getMenuBuilder()->getPartitionsMenu(false),
        ))?>
      </div>

      <div class="footer--copy">
        <div class="inner">
          <?php echo $this->getCopyright('copyright');?>
          <?php echo $this->getCopyright('shogo');?>
        </div>
      </div>

      <?php echo $this->textBlockRegister('Социальные сети в футере')?>

    </div>
  </div>

  <div class="footer--counters">
    <?php foreach($this->counters as $counter) {?>
      <?php echo $counter?>
    <?php } ?>
  </div>
</footer>

<?php $this->renderPartial('/popups/popups'); ?>