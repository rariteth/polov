<?php
/**
 * @var ProductController $this
 * @var FilterElementSlider $element
 */
?>

<div class="filter-item">
  <div class="filter-caption">Цена <span class="nocase">руб.</span></div>
  <div class="filter-body static-filters">
    <div class="slider-inputs group double-m">
      <div class="fl">
        <span class="slider-inp-label">от</span>
        <input id="filter-price-min" class="inp slider-inp" type="text" value="<?php echo $element->selectedMin?>" />
      </div>
      <div class="fr">
        <span class="slider-inp-label">до</span>
        <input id="filter-price-max" class="inp slider-inp" type="text" value="<?php echo $element->selectedMax?>" />
      </div>
    </div>
    <div class="relative">
      <div id="filter-price-slider"></div>
      <?php $element->render()?>
      <div class="slider-range group">
        <div class="fl"><?php echo $element->minValue?></div>
        <div class="fr"><?php echo $element->maxValue?></div>
      </div>
      <div class="slider-tooltip" id="filter-price-tooltip">
        Выбрано товаров: <span id="filter-price-tooltip-counter"></span>
        <a href="#" id="filter-price-tooltip-button">Показать</a>
      </div>
    </div>
    <script>
      var initPriceFilter = function(){
        $('#filter-price-slider').filterSlider({
          'ranges' :  <?php echo json_encode($element)?>,
          'controls' : {
            hiddenInput    : '#filter-price-input',
            minInput       : '#filter-price-min',
            maxInput       : '#filter-price-max',
            tooltip        : '#filter-price-tooltip',
            tooltipButton  : '#filter-price-tooltip-button',
            tooltipCounter : '#filter-price-tooltip-counter',
            filterButton   : '#filter-submit'
          }
        });
      };
      document.addEventListener('DOMContentLoaded', function() {
        $DOCUMENT.on('ready yiiListViewUpdated', function() {
          initPriceFilter();
        });
      });
    </script>
  </div>
</div>