<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @var SpecPricePopupWidget $this
 * @var Product $model
 */
?>
<div class="cheaper-popup" id="cheaper-popup--spec">
  <span class="cheaper-popup--close"></span>

  <div class="s18 uppercase bb m15 cheaper-popup--caption">Хотите велосипед уже сейчас? <br/>  Не ждите пятницы!</div>
  <div class="s16 m15">
    Оставьте свой номер телефона <br/> и мы запустим акцию персонально для Вас.
  </div>
  <?php echo $this->owner->getBuyCheaperForm()->render();?>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      if ( IS_MOBILE_WIDTH() ) return;

      setTimeout(function() {
        $('.cheaper-popup').fadeIn();
      }, 4000);

      $('.cheaper-popup--close').click(function() {
        $('.cheaper-popup').fadeOut();
      });
    });
  });
</script>
