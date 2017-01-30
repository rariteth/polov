<?php
/**
 * @var ProductController $this
 * @var Product $model
 * @var FActiveDataProvider $similarDataProvider
 * @var FActiveDataProvider $relatedDataProvider
 * @var FActiveDataProvider $colorsDataProvider
 * @var array $_data_
 * @var Product $product
 * @var Product[] $services
 */
?>
<?php if( $model->better_price ) { ?>
  <div class="cheaper-popup" id="cheaper-popup">
    <span class="cheaper-popup--close"></span>

    <div class="s18 uppercase bb m15 cheaper-popup--caption">Вы можете купить этот товар дешевле!</div>
    <div class="s16 m15">
      Подробная информация<br>
      у наших консультантов.
    </div>

    <?php echo $this->getBuyCheaperForm()->render();?>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      $(function() {
        if ( IS_MOBILE_WIDTH() ) return;

        setTimeout(function() {
          $('.cheaper-popup').fadeIn();
        }, 8000);

        $('.cheaper-popup--close').click(function() {
          $('.cheaper-popup').fadeOut();
        });
      });
    });
  </script>
<?php } ?>