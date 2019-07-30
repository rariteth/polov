<?php
/**
 * @var ProductController $this
 * @var \argilla\filter\components\elements\FilterElementSlider $element
 */
?>
<fieldset class="filter__group filter__group--collapsible js-filter-group">
  <div class="filter__group-caption js-toggle-filter-group">
    <?php echo $element->label;?>
    <div class="filter__group-toggler"></div>
  </div>
  <div class="filter__group-body">
    <div class="filter__slider">
      <div class="filter__slider-inputs-row">
        <input type="text" class="filter__slider-input filter__slider-input--min js-not-submit-on-change" id="filter-<?php echo $element->key?>-min" value="<?php echo $element->selectedMin?>">
        <input type="text" class="filter__slider-input filter__slider-input--max js-not-submit-on-change" id="filter-<?php echo $element->key?>-max"  value="<?php echo $element->selectedMax?>">
      </div>
      <div id="filter-<?php echo $element->key?>-slider" class="filter__slider-widget"></div>
      <?php echo $element->render()?>
      <div id="filter-<?php echo $element->key?>-tooltip" class="filter__slider-results" style="display: none">
        Найдено <span id="filter-<?php echo $element->key?>-tooltip-counter">0</span> товаров
        <a id="filter-<?php echo $element->key?>-tooltip-button" href="#" class="btn">показать</a>
      </div>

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
      <?php /*
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            $('.js-price-slider').filterSlider({
              ranges :  [0, 30000, 15600, 20100],
              tooltipDelay : 7000,
              controls : {
                hiddenInput    : '.js-price-slider-input',
                minInput       : '.js-price-slider-min',
                maxInput       : '.js-price-slider-max',
                tooltip        : '.js-price-slider-results',
                tooltipButton  : '.js-price-slider-button',
                tooltipCounter : '.js-price-slider-counter',
                filterButton   : '#filter-submit'
              }
            });
          });
        </script>
 */?>
    </div>
  </div>
</fieldset>

<?php /*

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
