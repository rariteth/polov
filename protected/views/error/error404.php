<?php
/**
 * @var ErrorController $this
 */
?>
<div class="wrapper">
  <div class="error-text">
    <div class="m10 no-print">
      <h1 class="error-code">
        <span>Ошибка</span>
        <span>404</span>
      </h1>

      <div class="error-note">
        <?php echo $this->textBlock('404'); ?>
      </div>
    </div>

    <div class="error-extra m20 no-print">
      <span>Не повезло с поиском?</span>
      <span>Повезет со скидкой!</span>
    </div>

    <div class="print-only">
      <img src="/i/404-bg.jpg">
    </div>

    <div class="error-info">
      <?php echo $this->textBlock('errorPromoCode', [
        '{contactUrl}' => $this->createUrl('contact/index'),
        '{indexUrl}' => $this->createUrl('index/index')
      ])?>
      <div class="text-center no-print">
        <a class="btn green-btn h33btn p40btn s19" href="<?php echo $this->createUrl('index/index')?>">Перейти на главную</a>
      </div>
    </div>
  </div>
</div>

<script>
  if ( window.IS_DESKTOP ) {
    document.addEventListener('DOMContentLoaded', function() {
      $('.js-print').click(function(e) {
        e.preventDefault();
        window.print();
      });
    });
  }
</script>

<?php /*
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
*/ ?>