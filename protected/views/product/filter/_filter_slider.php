<?php
/**
 * @var ProductController $this
 * @var \argilla\filter\components\elements\FilterElementSlider $element
 */
?>
<fieldset class="filter__group filter__group--collapsible js-spoiler is-expanded">
  <legend class="filter__group-caption js-toggle-spoiler">
    <?php echo $element->label;?>
    <i class="filter__group-toggler"></i>
  </legend>

  <div class="filter__group-body filter__slider js-spoiler-body">
    <div class="filter__slider-inputs">
      <input type="text" class="inp js-price-slider-min js-not-submit-on-change" id="filter-<?php echo $element->key?>-min" value="<?php echo $element->selectedMin?>">
      <input type="text" class="inp js-price-slider-max js-not-submit-on-change" id="filter-<?php echo $element->key?>-max"  value="<?php echo $element->selectedMax?>">
    </div>
    <div id="filter-<?php echo $element->key?>-slider" class="filter__slider-widget js-price-slider"></div>
    <?php echo $element->render()?>
    <div id="filter-<?php echo $element->key?>-tooltip" class="filter__slider-tooltip" style="display: none">Найдено <span id="filter-<?php echo $element->key?>-tooltip-counter">0</span> товаров <a class="js-toggle-mobile-filters" href="#" id="filter-<?php echo $element->key?>-tooltip-button">Показать</a></div>
    <script>
      var initFilter_<?php echo $element->key?> = function(){

        var key = '<?php echo $element->key?>';
        var slideId = '#filter-' + key + '-slider';
        $(slideId).filterSlider({
          ranges :  <?php echo json_encode($element)?>,
          controls : {
            hiddenInput    : '#filter-'+key+'-input',
            minInput       : '#filter-'+key+'-min',
            maxInput       : '#filter-'+key+'-max',
            tooltip        : '#filter-'+key+'-tooltip',
            tooltipButton  : '#filter-'+key+'-tooltip-button',
            tooltipCounter : '#filter-'+key+'-tooltip-counter',
            filterButton   : '#filter-submit'
          },
        });
      };

      document.addEventListener('DOMContentLoaded', function() {
        $(document).on('ready yiiListViewUpdated', function() {
          initFilter_<?php echo $element->key?>();
        }).trigger('ready');
      });
    </script>
  </div>
</fieldset>

