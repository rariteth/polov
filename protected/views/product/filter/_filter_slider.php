<?php
/**
 * @var ProductController $this
 * @var FilterElementSlider $element
 */
?>

<div class="filter-item<?php echo $element->key == 'price' || $element->isSelected() ? ' always-visible' : ' collapsed'?>">
  <div class="filter-caption">

    <span>
      <span class="filter-caption-text"><?php echo $element->label?></span>
    </span>
    <span>
      <?php if( !empty($element->notice) ) { ?>
        <span class="question-tooltip css-tooltip tooltip-inside data-tooltip">
          <span class="tooltip" data-tooltip="<?php echo CHtml::encode($element->notice)?>"></span>
        </span>
      <?php } ?>
      <span class="toggler js-toggle-filter"></span>
    </span>
  </div>
  <div class="filter-body slider-filter-body">
    <div class="slider-inputs group double-m">
      <div class="fl">
        <span class="slider-inp-label">от</span>
        <input id="filter-<?php echo $element->key?>-min" class="inp slider-inp" type="text" value="<?php echo $element->getSelectedMin()?>" />
      </div>
      <div class="fr">
        <span class="slider-inp-label">до</span>
        <input id="filter-<?php echo $element->key?>-max" class="inp slider-inp" type="text" value="<?php echo $element->getSelectedMax()?>" />
      </div>
    </div>
    <div class="relative">
      <div id="filter-<?php echo $element->key?>-slider"></div>
      <?php $element->render()?>
      <div class="slider-range group">
        <div class="fl"><?php echo $element->minValue?></div>
        <div class="fr"><?php echo $element->maxValue?></div>
      </div>
      <div class="slider-tooltip" id="filter-<?php echo $element->key?>-tooltip">
        Выбрано товаров: <span id="filter-<?php echo $element->key?>-tooltip-counter"></span>
        <a href="#" id="filter-<?php echo $element->key?>-tooltip-button">Показать</a>
      </div>
    </div>
    <script>
      var initFilter_<?php echo $element->key?> = function(){
        var key = '<?php echo $element->key?>';
        var easing = key === 'price';

        $('#filter-' + key + '-slider').filterSlider({
          easing: easing,
          ranges :  <?php echo json_encode($element)?>,
          tooltipDelay : 30000,
          applyImmediately: true,
          submitImmediately: true,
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
        });
      });
    </script>
  </div>
</div>
