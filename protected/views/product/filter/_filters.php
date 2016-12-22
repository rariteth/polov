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
  <?php $filter->render->setSubmitType(FilterRender::HISTORY_SUBMIT_TYPE) ?>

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
      <?php ///$this->renderPartial('filter/_filter_slider', array('element' => $filter->elements[ProductFilterBehavior::FILTER_PRICE], 'counter' => $counter++))?>
    <?php } ?>

    <?php foreach($filter->getElements(false) as $element) { ?>
      <?php if( $element->key == ProductFilterBehavior::FILTER_COLOR ) { ?>
        <?php $this->renderPartial('filter/_filter_color', array('element' => $element, 'counter' => $counter++) )?>
      <?php } else if( $element instanceof FilterElementSlider ) {?>
        <?php $this->renderPartial('filter/_filter_slider', array('element' => $element, 'counter' => $counter++))?>
      <?php } else { ?>
        <?php $this->renderPartial('filter/_filter_element', array('element' => $element, 'counter' => $counter++))?>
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
  </div>

  <div class="text-center half-m">
    <a href="#" class="btn collapse-filters-btn gray-contour-btn h33btn p30btn s14 js-collapse-filters"><span>Развернуть все</span><span>Свернуть все</span></a>
  </div>

  <?php echo $filter->render->end()?>

</div>

<?php } ?>
