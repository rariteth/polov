<?php
/**
 * @var ErrorController $this
 */
?>
<div class="wrapper">
  <div class="error-text">
    <h1 class="error-code">
      <span>Ошибка</span>
      <span>404</span>
    </h1>

    <div class="error-note">
      <?php // echo CHtml::encode($this->errorMessage); ?>
      Страница отстутствует<br />
      или была удалена
    </div>
  </div>
</div>
<div class="stones stones-1"></div>
<div class="stones stones-2"></div>

<script>
  if ( window.IS_DESKTOP ) {
    document.addEventListener('DOMContentLoaded', function() {
      var startPoint = [0, 0];

      $('body').on('mouseenter', function(e) {
        startPoint = [e.screenX, e.screenY];
      }).on('mousemove', function(e) {
        position = [startPoint[0] - e.screenX, startPoint[1] - e.screenY];
        if ( position[0] < 0 ) {
          position[0] *= -1;
        }
        if ( position[1] < 0 ) {
          position[1] *= -1;
        }
        $('.stones-1').css({
          left: position[0] * .05,
          top: position[1] * .1
        });
        $('.stones-2').css({
          left: position[0] * .1,
          top: position[1] * .25
        });
      });
    });
  }
</script>