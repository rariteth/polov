<?php
/**
 * @var FController $this
 */
?>

<?php $this->renderPartial('/popups/_callback', $_data_)?>

<?php $this->renderPartial('/user/_login_popup', $_data_)?>

<?php //$this->renderPartial('/popups/_compare', $_data_)?>

<?php $this->renderPartial('/popups/_fastorder', $_data_)?>

<?php $this->renderPartial('/popups/_request', $_data_)?>

<?php // Рейтинг критиков ?>
<div class="popup tags-popup" id="tags-popup">
  <div class="popup--close js-close-popup"></div>
  <div class="js-ajax-data"></div>
</div>

<?php // Подтверждение возраста ?>
<!--noindex-->
<div class="popup age-popup" id="age-popup">
  <div class="popup--close js-close-popup"></div>
  <div class="age-popup--caption">18+</div>
  <div class="age-popup--subcaption">Добро пожаловать</div>
  <div class="age-popup--text">
    Контент сайта рассчитан на посетителей,<br>
    достигших 18 лет. Пожалуйста, подтвердите<br>
    Ваше совершеннолетие!
  </div>
  <div class="age-popup--button js-confirm-age-popup">Подтвердить</div>
</div>
<div class="popup age-popup" id="age-popup-warning">
  <div class="popup--close js-close-popup"></div>
  <div class="age-popup--caption">18+</div>
  <div class="age-popup--text">
    Уважаемый посетитель, мы вынуждены<br>
    отказать Вам в посещении.<br>
    Контент сайта предназначен только<br>
    для посетителей, достигших 18 лет.
  </div>
</div>
<!--/noindex-->

<!--noindex-->
  <div class="popup bonuses--hint" id="bonuses--hint">
    <div class="popup--close js-close-popup"></div>
    <?php echo $this->textBlockRegister('Подсказка по бонусным баллам', '', null);?>
  </div>
<!--/noindex-->

<div class="rotate-device-dummy">
  <span>Пожалуйста,<br> переверните устройство</span>
</div>

<?php //if( $this->id != 'order' ) $this->renderPartial('/panel/panel', $_data_)?>