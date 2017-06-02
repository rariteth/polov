<?php
/**
 * @var ProductController $this
 * @var FilterElementSlider $element
 */
?>

<div class="filters--slider" style="display: none" id="price-slider-block">
  <div class="slider--inputs">
    <span class="slider--label">от</span>
    <input id="filter-<?php echo $element->key?>-min" class="inp slider--inp" type="text" value="0<?php // echo $element->selectedMin?>" />
    <span class="slider--label">до</span>
    <input id="filter-<?php echo $element->key?>-max" class="inp slider--inp" type="text" value="5000<?php // echo $element->selectedMax?>" />
    <span class="slider--label">руб.</span>
  </div>
  <div class="slider--body">
    <div id="filter-<?php echo $element->key?>-slider"></div>
    <?php $element->render()?>
    <div class="slider--tooltip" id="filter-<?php echo $element->key?>-tooltip">Выбрано товаров: <span id="filter-<?php echo $element->key?>-tooltip-counter"></span> <a href="#" id="filter-<?php echo $element->key?>-tooltip-button">Показать</a></div>
  </div>
  <script>
    var initFilter_<?php echo $element->key?> = function(){
      var key = '<?php echo $element->key?>';
      var easing = key === 'price_slider';

      $('#filter-' + key + '-slider').filterSlider({
        easing: easing,
        // ranges :  <?php echo json_encode($element)?>,
        ranges: [0, 60000, 0, 5000, 10],
        controls : {
          hiddenInput    : '#filter-'+key+'-input',
          minInput       : '#filter-'+key+'-min',
          maxInput       : '#filter-'+key+'-max',
          tooltip        : '#filter-'+key+'-tooltip',
          tooltipButton  : '#filter-'+key+'-tooltip-button',
          tooltipCounter : '#filter-'+key+'-tooltip-counter',
          filterButton   : '#filter-submit'
        }
      });
    };

    document.addEventListener('DOMContentLoaded', function() {
      $DOCUMENT.on('ready yiiListViewUpdated', function() {
        initFilter_<?php echo $element->key?>();
      }).trigger('ready');
    });
  </script>
  <div class="text-center">
    <button class="submit-btn" id="filter-submit" style="display: none">Применить</button>
  </div>
</div>