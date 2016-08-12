<?php
/**
 * @var FController $this
 */
?>
<div class="popup" id="callback-popup">
  <span class="popup--close js-popup-close"></span>
  <div class="uppercase bb normal-m">Заявка на звонок</div>
  <div class="s12 normal-m">
    <?php echo $this->textBlockRegister('Текст в попате обратного звонка', 'Пожалуйста, введите данные о себе.<br>Наш менеджер свяжется с Вами в течение часа.');?>
  </div>
  <?php echo $this->callbackForm?>
</div>