<?php
/**
 * @var ProductController $this
 * @var ProductType[] $types
 * @var FActiveDataProvider $actionDataProvider
 * @var Tag[] $tags
 * @var array $_data_
 * @var array $typeMenu
 * @var Banner[] $banners
 * @var Product[] $services
 * @var ProductSection $model
 * @var Filter $selection
 */
?>
<?php if( isset($selection) ) { ?>
  <div class="selection">
  <?php echo $selection->render->begin(null, $this->createUrl('product/selection'));?>
  <?php $selection->render->setSubmitType(FilterRender::CUSTOM_SUBMIT_TYPE) ?>
  <?php //$selection->render->submitProperty()?>

    <div class="selection--caption">Подбор велосипеда</div>
    <?php $selection->render->renderClearFilterButton('Очистить', ['class' => 'selection--clear'])?>

      <div class="group">
        <div class="selection--filters-container">

          <?php foreach($selection->getElements(false, ['price']) as $element) { ?>
            <div class="selection--filter">
              <div class="selection--label"><?php echo $element->label?></div>
              <div class="selection--input">
                <select name="<?php echo $element->getName()?>">
                  <option value="">Любой</option>
                  <?php foreach($element->getItems() as $item) { ?>
                    <?php echo CHtml::tag('option', CMap::mergeArray(array('id' => $item->cssId, 'value' => $item->id), $item->isSelected() ? array('selected' => 'selected') : array()), $item->getLabel());?>
                  <?php } ?>
                </select>
              </div>
            </div>
          <?php } ?>

          <?php if( $element = $selection->getElementByKey('price') ) {?>
            <div class="selection--filter">
              <div class="slider-inputs group double-m">
                <div class="fl">
                  <span class="slider-inp-label"><?php echo $element->label?> от</span>
                  <input id="filter-<?php echo $element->key?>-min" class="inp slider-inp" type="text" value="<?php echo $element->selectedMin?>" />
                </div>
                <div class="fr">
                  <span class="slider-inp-label">до</span>
                  <input id="filter-<?php echo $element->key?>-max" class="inp slider-inp" type="text" value="<?php echo $element->selectedMax?>" />
                  <span class="slider-inp-label">руб.</span>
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
                  Выбрано товаров:
                  <span id="filter-<?php echo $element->key?>-tooltip-counter"></span>
                  <a href="#" id="filter-<?php echo $element->key?>-tooltip-button">Показать</a>
                </div>
              </div>
              <script>
                var initFilter_<?php echo $element->key?> = function() {
                  var key = '<?php echo $element->key?>';
                  $('#filter-<?php echo $element->key?>-slider').filterSlider({
                    'ranges' :  <?php echo json_encode($element)?>,
                    'controls' : {
                      hiddenInput    : '#filter-'+key+'-input',
                      minInput       : '#filter-'+key+'-min',
                      maxInput       : '#filter-'+key+'-max',
                      tooltip        : '#filter-'+key+'-tooltip',
                      tooltipButton  : '#filter-'+key+'-tooltip-button',
                      tooltipCounter : '#filter-'+key+'-tooltip-counter',
                      filterButton   : '#filter-submit'
                    },
                    ajaxSubmit : false
                  });
                };
                document.addEventListener('DOMContentLoaded', function() {
                  $DOCUMENT.on('ready argillaFilterUpdated', function() {
                    initFilter_<?php echo $element->key?>();
                  });
                });
              </script>
            </div>
          <?php }?>
        </div>


        <div class="selection-checkboxes">
          <div class="checkbox-item">
            <label class="checkbox">
              <input type="checkbox" />
              Со скидкой
            </label>
          </div>
          <div class="checkbox-item">
            <label class="checkbox">
              <input type="checkbox" />
              С подарком
            </label>
          </div>
        </div>

        <div class="text-right">
          <?php $selection->render->renderSubmitButton('Подобрать', ['class' => 'btn black-btn h33btn p12btn s14', 'id' => 'filter-submit']);?>
        </div>
      </div>

    <?php echo $selection->render->end();?>
  </div>
<?php }?>