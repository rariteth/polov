<?php
/**
 * @var FController $this
 */
?>

<div class="popup found-cheaper-popup" id="found-cheaper-popup">
  <button class="popup--close js-close-popup"></button>
  <div class="popup--caption"><span>Нашли товар дешевле?</span></div>

  <div class="popup--text">
    <p>Не проблема, договоримся!</p>
    <p>Оставьте заявку, и мы предложим Вам скидку</p>
  </div>

  <?php echo $this->buyCheaperRequestForm ?>

  <?php /*
  <form class="form one-column-form found-cheaper-form" action="/" method="post">
    <div class="form-row">
      <div class="form-field">
        <input type="tel" class="inp" placeholder="Номер телефона*" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-field">
        <textarea class="textarea" placeholder="Комментарий"></textarea>
      </div>
    </div>
    <div class="form-submit">
      <button class="submit-button">Получить скидку</button>
    </div>
  </form>
 */ ?>

  <div class="found-cheaper-popup--footer">
    Вы также можете позвонить нам или отправить заявку на Email
    <div class="found-cheaper-popup--footer-group">
      <a href="tel:88005556434">8-800-555-64-34</a>
      <a href="mailto:info@oboi-ma.ru">info@oboi-ma.ru</a>
    </div>
  </div>
  <?php $terms = trim($this->textBlockRegister('Нашли дешевле - Полные условия акции', ''))?>
  <?php if (!empty($terms)) {?>
    <div class="found-cheaper-popup--terms js-popup-spoiler">
      <button class="found-cheaper-popup--terms-caption js-popup-spoiler-trigger">Полные условия акции</button>
      <div class="found-cheaper-popup--terms-content">
        <?php echo $terms ?>
      </div>
    </div>
  <?php } ?>
</div>
