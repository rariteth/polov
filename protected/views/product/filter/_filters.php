<?php
/**
 * @var ProductController $this
 * @var Filter $filter
 */
?>
<?php if( isset($filter) ) { ?>
<?php $counter = 0; ?>
<div class="left-filters mobile-full-size-popup m20" id="left-filter">
  <span class="popup--close mobile-filters-close js-mobile-filters-close"></span>

  <?php echo $filter->render->begin() ?>
  <?php $filter->render->setSubmitType(FilterRender::LIST_VIEW_SUBMIT_TYPE) ?>

  <div class="normal-m">
    <?php if( $items = $filter->getSelectedItems() ) { ?>
      <div class="filter-item always-visible">
        <div class="filter-caption">Ваш выбор</div>
        <div class="filter-body static-filters selected-filters-block">
          <div class="extended-m">
            <?php foreach($items as $item) { ?>
              <div class="selected-filter">
                <span><?php echo isset($item->parent) ? $item->parent->label.': ' : ''?> <?php echo $item->label?></span>
                <?php if( !$item->isDisabled() ) { ?>
                  <?php $item->renderRemoveButton('')?>
                <?php } ?>
              </div>
            <?php } ?>
          </div>
          <?php if( $filter->showClearButton() ) { ?>
          <div class="text-center half-m">
            <?php $filter->render->renderClearFilterButton('Очистить выбор', array('class' => 'btn gray-contour-btn h33btn p30btn s14 js-clear-filters'))?>
          </div>
          <?php } ?>
        </div>
      </div>
    <?php } ?>

    <div class="filters-block-caption">
      Фильтры
    </div>

    <?php if( isset($filter->elements[ProductFilterBehavior::FILTER_PRICE]) ) { ?>
      <?php $this->renderPartial('filter/_filter_slider', array('element' => $filter->elements[ProductFilterBehavior::FILTER_PRICE], 'counter' => $counter++))?>
    <?php } ?>

    <?php foreach($filter->getElements(false, array(ProductFilterBehavior::FILTER_COLOR, ProductFilterBehavior::FILTER_PRICE)) as $element) { ?>
      <?php if( $element instanceof FilterElementSlider) { ?>
        <?php $this->renderPartial('filter/_filter_slider', array('element' => $element, 'counter' => $counter++))?>
      <?php } else { ?>
        <div class="filter-item<?php echo $counter++ > ProductFilterBehavior::DETAILED_ELEMENTS && !$element->isSelected() ? ' collapsed' : ''?><?php echo $element->getShowPopular() ? ' show-popular' : ' show-all'?>">
          <div class="filter-caption">
            <span>
              <span class="filter-caption-text"><?php echo $element->label?></span>
            </span>
            <span>
              <?php if( !empty($element->notice) ) { ?>
              <span class="question-tooltip css-tooltip tooltip-inside">
                <span class="tooltip">
                  <?php echo $element->notice?>
                </span>
              </span>
              <?php } ?>
              <span class="toggler js-toggle-filter"></span>
            </span>
          </div>
          <fieldset class="filter-body">
            <?php foreach($element->getItems() as $item) { ?>
              <div class="checkbox-field<?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
                <?php $item->render('{input} {beginLabel}{labelTitle}{hint}{endLabel} <span class="amount">({amount})</span>')?>
              </div>
            <?php } ?>
            <?php if( $element->getShowPopular() ) { ?>
            <div class="toggle-more-block">
              <a href="#" class="btn more-filters-btn gray-contour-btn h33btn p30btn s14 js-more-filter-items"><span>Еще</span><span>Свернуть</span></a>
            </div>
            <?php } ?>
          </fieldset>
        <?php echo CHtml::closeTag('div')?>
      <?php } ?>
    <?php } ?>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        $(document).on('yiiListViewUpdated argillaFilterUpdated ready', function() {
          $('.filter-item.show-popular').each(function() {
            var $this = $(this);

            if ( $this.find('.checkbox-field:not(.popular) :checked').length ) {
              $this.addClass('show-all');
            }

            if ( !$this.find('.checkbox-field:not(.popular)').length ) {
              $this.find('.toggle-more-block').hide();
            }
          });
        });
      });
    </script>

    <?php if( $color = $filter->getElementByKey(ProductFilterBehavior::FILTER_COLOR) ) { ?>
      <?php $this->renderPartial('filter/_filter_color', array('element' => $color) )?>
    <?php } ?>
  </div>

  <div class="text-center half-m">
    <a href="#" class="btn collapse-filters-btn gray-contour-btn h33btn p30btn s14 js-collapse-filters"><span>Развернуть все</span><span>Свернуть все</span></a>
  </div>

  <?php echo $filter->render->end()?>

</div>

<?php } ?>
