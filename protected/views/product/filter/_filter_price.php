<?php
/**
 * @var ProductController $this
 * @var FilterElementSlider $element
 */
?>

<div class="filter--group filter--group_price">
  <div class="filter--group-header">
    <div class="filter--group-name">Цена</div>
  </div>
  <div class="filter--group-body filter--group-body_price">
    <div class="filter--price-labels">
      <div class="filter--group-part">
        <label class="filter--price-label-item" for="filter-<?php echo $element->key?>-min">от</label>
        <input type="text" class="inp" id="filter-<?php echo $element->key?>-min" value="<?php echo $element->selectedMin?>"/>
      </div>
      <div class="filter--group-part">
        <label class="filter--price-label-item" for="filter-<?php echo $element->key?>-max">до</label>
        <input type="text" class="inp" id="filter-<?php echo $element->key?>-max"  value="0<?php echo $element->selectedMax?>" />
      </div>
    </div>

    <div class="filter--price-slider js-filter-<?php echo $element->key?>-slider"></div>
    <?php $element->render()?>
    <div class="slider--tooltip" style="display: none" id="filter-<?php echo $element->key?>-tooltip">Выбрано товаров: <span id="filter-<?php echo $element->key?>-tooltip-counter"></span> <a href="#" id="filter-<?php echo $element->key?>-tooltip-button">Показать</a></div>
  </div>
</div>

  <script>
    var initFilter_<?php echo $element->key?> = function(){
      var key = '<?php echo $element->key?>';
      var easing = key === 'price_slider';

      $('#filter-' + key + '-slider').filterSlider({
        easing: easing,
        ranges :  <?php echo json_encode($element)?>,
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
      $(document).on('ready yiiListViewUpdated', function() {
        initFilter_<?php echo $element->key?>();
      }).trigger('ready');
    });
  </script>


  <div class="text-center">
    <button class="submit-btn" id="filter-submit" style="display: none">Применить</button>
  </div>
