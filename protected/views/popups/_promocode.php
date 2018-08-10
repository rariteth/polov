<?php
/**
 * @var FController $this
 */
?>

<a class="promocode-popup-link js-overlay js-promocode-popup-link" href="#promocode-popup">Получить промокод <button class="promocode-popup-link--close js-close-promocode-teaser"></button></a>

<div class="popup promocode-popup" id="promocode-popup">
  <button class="popup--close js-close-popup"></button>
  <div class="popup--caption"><span>Получить промокод</span></div>

  <div class="popup--text">
    <p class="popup--subcaption">Скидки от 7% до 12%</p>
    <p>Выбирайте/заказывайте обои в лучшем шоуруме<br> Москвы и получайте скидку!</p>
  </div>

  <div class="popup--flex-group">
    <div class="popup--group">
      <?php echo $this->promoCodeRequestForm?>
      <?php /*
      <form class="form one-column-form promocode-form" action="/" method="post">
        <div class="form-row">
          <div class="form-field">
            <input type="text" class="inp" placeholder="Ваше имя*" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="email" class="inp" placeholder="Электронная почта*" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="tel" class="inp" placeholder="Телефон*" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <textarea class="textarea" placeholder="Введите интересующие вас артикулы и каталоги. Возможно, у вас какой-то другой вопрос?" rows="5"></textarea>
          </div>
        </div>
        <div class="form-submit">
          <button class="submit-button">Выслать промокод</button>
        </div>
      </form>
      */ ?>
      <ul class="promocode-popup--features">
        <li>Более 2000 коллекций обоев, кофе, чай, шоколад, Wi-Fi</li>
        <li>Просторный шоурум</li>
        <li>Бесплатная парковка по звонку</li>
        <li>Профессиональные консультации и подбор</li>
        <li>Комната отдыха для клиентов с детьми и уставших выбирать :)</li>
      </ul>
    </div>
    <div class="promocode-popup--icons">
      <div class="item">
        <img src="/i/delivery-feature.svg" alt="" />
        <div class="item--text">
          Бесплатная доставка<br>
          по Москве (в пределах МКАД,<br>
          при сумме заказа от 15 000 ₽)
        </div>
      </div>
      <div class="item">
        <img src="/i/gift-feature.svg" alt="" />
        <div class="item--text">
          При заказе от 5 рулонов,<br>
          стоимостью более 3 000 ₽ -<br>
          клей Kleo de luxe в подарок
        </div>
      </div>
    </div>
  </div>

  <div class="promocode-popup--footer">
    <img src="/i/showroom.jpg" alt="" />
    * Промокод не распространяется на товары фабрик Arte, Eijffinger, Hookedonwalls, Khroma, Architector, Aura, Epoca Wallcovering, Grandeco, KT Exclusive, Lincrusta, Limonta, NLXL, Sirpi, Tiffany, York, Wallquest, Zambaiti, Etro (Rasch), Marburg, BN International, Thibaut, Casamance, Prestigiuos, Casadeco, Rasch, A.S.CREATION, Lutece, Ugepa, Zoffany, SANDERSON, Designers Guild, Morris&amp;Co а также на товар со сниженной ценой
  </div>
</div>
