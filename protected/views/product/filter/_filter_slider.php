<?php
/**
 * @var ProductController $this
 * @var \argilla\filter\components\elements\FilterElementSlider $element
 */
?>
  <div class="filter__group">
    <div class="filter__group-header">
      <div class="filter__group-label">Цена, <span class="currency"><span>₽</span></span></div>
    </div>
    <div class="filter__slider">
      <div id="filter-<?php echo $element->key?>-slider"></div>
      <?php echo $element->render()?>
      <div class="filter__slider-label filter__slider-label--min"><?php echo $element->getMinValue()?></div>
      <div class="filter__slider-label filter__slider-label--max"><?php echo $element->getMaxValue()?></div>
      <input type="hidden" class="inp" id="filter-<?php echo $element->key?>-min" value="<?php echo $element->selectedMin?>"/>
      <input type="hidden" class="inp" id="filter-<?php echo $element->key?>-max"  value="<?php echo $element->selectedMax?>" />
    </div>
  </div>
  <div class="slider--tooltip" style="display: none" id="filter-tooltip">Выбрано товаров: <span id="filter-tooltip-counter">0</span> <a href="#" id="filter-tooltip-button">Показать</a></div>

  <script>
    var initFilter_<?php echo $element->key?> = function(){

      var key = '<?php echo $element->key?>';
      var slideId = '#filter-' + key + '-slider';
      $(slideId).filterSlider({
        sliderOptions : {
          create: function() {
            $(slideId).find('.ui-slider-handle:first').html($('<span>' + $(this).slider('values')[0].toLocaleString() + ' <span class="currency"><span>руб.</span></span></span>'));
            $(slideId).find('.ui-slider-handle:last').html($('<span>' + $(this).slider('values')[1].toLocaleString() + ' <span class="currency"><span>руб.</span></span></span>'));
          },
          slide: function(event, ui) {
            $(ui.handle).html($('<span>' + ui.value.toLocaleString() + '<span class="currency"><span>руб.</span></span></span>'));
          },
        },
        ranges :  <?php echo json_encode($element)?>,
        controls : {
          hiddenInput    : '#filter-'+key+'-input',
          minInput       : '#filter-'+key+'-min',
          maxInput       : '#filter-'+key+'-max',
          tooltip        : '#filter-tooltip',
          tooltipButton  : '#filter-tooltip-button',
          tooltipCounter : '#filter-tooltip-counter',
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

<?php /*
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
        <input type="text" class="inp" id="filter-<?php echo $element->key?>-max"  value="<?php echo $element->selectedMax?>" />
      </div>
    </div>

    <div id="filter-<?php echo $element->key?>-slider" class="filter--price-slider"></div>
    <?php echo $element->render()?>
    <div class="slider--tooltip" style="display: none" id="filter-tooltip">Выбрано товаров: <span id="filter-tooltip-counter">0</span> <a href="#" id="filter-tooltip-button">Показать</a></div>
  </div>

  <script>
    var initFilter_<?php echo $element->key?> = function(){

      var key = '<?php echo $element->key?>';

      $('#filter-' + key + '-slider').filterSlider({
        ranges :  <?php echo json_encode($element)?>,
        controls : {
          hiddenInput    : '#filter-'+key+'-input',
          minInput       : '#filter-'+key+'-min',
          maxInput       : '#filter-'+key+'-max',
          tooltip        : '#filter-tooltip',
          tooltipButton  : '#filter-tooltip-button',
          tooltipCounter : '#filter-tooltip-counter',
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

  <div class="text-center">
    <button class="submit-btn" id="filter-submit" style="display: none">Применить</button>
  </div>
</div>

 */?>