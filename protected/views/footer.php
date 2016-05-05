<?php
/**
 * @var FController $this
 */
?>

<footer class="footer">
  <div class="wrapper level-1-paddings footer--inner">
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
            'htmlOptions' => array(
              'class' => 'inp',
              'placeholder' => 'Поиск...'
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
            <li><a href="">Оплата и доставка</a></li>
            <li><a href="">Адреса магазинов</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="footer--menu-line">
      <div class="footer--block top-aligned footer--menu-block">
        <div class="inner">
          <div class="extended-m">
            <a href="" class="footer--caption">О компании</a>
          </div>
          <div class="menu vertical-menu footer-inline-menu">
            <ul>
              <li><a href="">Сотрудничество</a></li>
              <li><a href="">Отзывы</a></li>
              <li><a href="">Публикации и видео</a></li>
              <li><a href="">Контакты / Вакансии</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="footer--block top-aligned footer--menu-block">
        <div class="inner">
          <div class="extended-m">
            <a href="" class="footer--caption">Услуги</a>
          </div>
          <div class="menu vertical-menu footer-inline-menu">
            <ul>
              <li><a href="">Наши услуги</a></li>
              <li><a href="">Доставка и оплата</a></li>
              <li><a href="">Гарантии и сервис</a></li>
              <li><a href="">Возврат и обмен</a></li>
              <li><a href="">Как сделать заказ</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="only-mobile footer--menu-block">
        <a href="" class="footer--caption green">Авторизация</a>
      </div>
    </div>

    <div class="footer--block top-aligned">
      <div class="inner">
        <div class="footer--caption normal-m footer--pay-systems-caption">Принимаем к оплате</div>
        <div class="text-center">
          <table class="footer--pay-systems">
            <tr>
              <td>
                <img src="/i/icon-pay-visa.png" alt="VISA" />
              </td>
              <td>
                <img src="/i/icon-pay-mastercard.png" alt="MasterCard" />
              </td>
              <td>
                <img src="/i/icon-pay-qiwi.png" alt="QIWI" />
              </td>
              <td>
                <img src="/i/icon-pay-wallet.png" alt="Wallet" />
              </td>
            </tr>
            <tr>
              <td>
                <img src="/i/icon-pay-webmoney.png" alt="Webmoney" />
              </td>
              <td>
                <img src="/i/icon-pay-yandex.png" alt="Яндекс.Деньги" />
              </td>
              <td>
                <img src="/i/icon-pay-alpha.png" alt="АльфаБанк" />
              </td>
              <td>
                <img src="/i/icon-pay-bank.png" alt="Банк" />
              </td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="footer--menu-container">
    <div class="menu horizontal-menu footer-menu">
      <ul>
        <li><a href="">Велосипеды</a></li>
        <li><a href="">Фитнес</a></li>
        <li><a href="">Зимний спорт</a></li>
        <li><a href="">Активный отдых и туризм</a></li>
        <li class="auth-link"><a href="">Авторизация</a></li>
      </ul>
    </div>
  </div>

  <div class="wrapper footer--inner">
    <div class="footer--block footer--socials">
      <a href="https://www.facebook.com/BikesSportiv" class="sm-fb"></a>
    </div>
    <div class="footer--block footer--socials">
      <a href="http://vk.com/bikes.sportiv" class="sm-vk"></a>
    </div>
    <div class="footer--block footer--socials">
      <a href="http://www.youtube.com/user/bikesportiv" class="sm-utb"></a>
    </div>
    <div class="footer--block footer--socials">
      <a href="http://instagram.com/Bikesportiv" class="sm-inst"></a>
    </div>

    <div class="footer--block footer--service">
      <div class="caption">Веломастерская</div>
      <div><a href="tel:84997058812">8 (499) 705-88-12</a></div>
      <a href="" class="btn white-contour-btn thick-border h36btn p25btn s15 uppercase medium">Услуги</a>
    </div>
  </div>

  <div class="footer--copy">
    <?php echo $this->getCopyright('copyright');?>
    <?php echo $this->getCopyright('shogo');?>
  </div>

  <div class="footer--counters">
    <?php foreach($this->counters as $counter) {?>
      <?php echo $counter?>
    <?php } ?>
  </div>
</footer>

<?php $this->renderPartial('/popups/popups'); ?>