<?php
/**
 * @var FController $this
 * @var FForm $form
 */
?>


<div class="popup" id="popup-rent">
  <!--noindex-->
  <span class="popup--close js-popup-close"></span>

  <div class="popup-body-template" style="display: none;">
    <div class="uppercase bb">Арендовать {name}</div>
    <div class="s12">
      Вы можете взять {name} в пользование на срок от 1 до 24 месяцев, <br/>
      а затем выкупить его, либо вернуть обратно. </div>
  </div>

  <div class="normal-m popup-body"></div>

  <div id="rent-form-success" style="display: none">
    Ваша заявка принята
  </div>

  <?php echo $form ?>
  <!--/noindex-->
</div>