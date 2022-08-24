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
          <div class="footer__address-caption">Магазин-салон и пункт самовывоза:</div>
          <p>
            <a href="/contacts/">Москва, Дорогобужская&nbsp;14, корпус&nbsp;1, подъезд&nbsp;7, проходная Мосточлегмаш.</a>
          </p>
          <p>
            <a href="/contacts/?address">МО, Одинцово, Маковского&nbsp;20</a>
          </p>
          <?php // echo ViewHelper::contact()->address;?>
        </div>
        <div class="footer__phones">
          <?php $phones = ViewHelper::phones(); ?>
          <?php if( count($phones) > 0 ) { ?>
            <?php foreach ($phones as $key => $phone) {?>
              <p class="item">
                <a href="tel:<?php echo $phone->getClearPhone();?>" data-event="click" data-event-name="clicktel">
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
                <a href="mailto:<?php echo $phone->getClearPhone();?>" data-event="click" data-event-name="clockemail" >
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
        <div class="footer__menu-bottom">
          <div>
            <div><a class="footer__policy-link" <?php echo(Yii::app()->request->getCurrentFilterUrl() != '/politika_konfidencialnosti/' ?'href="/politika_konfidencialnosti/"' : '' ) ?>>Политика конфиденциальности</a></div>
            <div><a class="footer__policy-link" <?php echo(Yii::app()->request->getCurrentFilterUrl() != '/publichnaya_oferta/' ?'href="/publichnaya_oferta/"' : '' ) ?>>Публичная оферта</a></div>
          </div>
          <a class="footer__yamarket" href="https://clck.yandex.ru/redir/dtype=stred/pid=47/cid=2508/*http://market.yandex.ru/shop/221783/reviews" target="_blank"><img src="https://clck.yandex.ru/redir/dtype=stred/pid=47/cid=2505/*https://grade.market.yandex.ru/?id=221783&action=image&size=0" style="border: none" width="88" height="31" alt="Читайте отзывы покупателей и оценивайте качество магазина на Яндекс.Маркете" /></a>
        </div>
      </div>

    </div>

    <div class="footer__copyright">
      <div class="footer__copyright-item footer__copyright-item--company">
        <?php echo $this->getCopyright('copyright');?>
      </div>
      <div class="footer__copyright-item footer__copyright-item--requisites">
        ООО &laquo;АйТи Олимп&raquo;<br>
        Юридический адрес: 143006, МО, Одинцово, Маковского&nbsp;20
      </div>
      <div class="footer__copyright-item footer__copyright-item--requisites nowrap">
        ОГРН 1125032007847<br>
        ИНН/КПП 5032256149/503201001
      </div>
      <div class="footer__copyright-item footer__copyright-item--dev">
        <?php echo $this->getCopyright('shogo');?>
      </div>
    </div>
  </div>
</footer>

<!-- jivosite -->
<section class="jivo_widget" id="jivo_custom_widget">
  <div class="jivo_widget-img">
    <img src="/i/jivo_widget.svg" alt="маскот" >
  </div>
  <div class="jivo_widget-text">
   <span>Пол Полыч</span>
  </div>
</section>
<!-------------->

<?php $this->renderPartial('/popups/popups'); ?>
