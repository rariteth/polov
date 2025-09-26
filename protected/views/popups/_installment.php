<?php
/**
 * @var FController $this
 */
?>
<div class="popup feedback-popup" id="installment-popup">
  <button class="popup__close js-close-popup"></button>
  <div class="popup__caption"><span>Забирайте сейчас, платите потом</span></div>
  <div class="popup__caption_under">Рассрочка без процентов и скрытых платежей.<br><br>
  Оставьте свои контакты и получите выгодное предложение!</div>
  
  <?php echo $this->installmentForm?>
</div>
