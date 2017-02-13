<div class="filter-item<?php echo $counter++ > ProductFilterBehavior::DETAILED_ELEMENTS && !$element->isSelected() ? ' collapsed' : ''?><?php echo $element->getShowPopular() ? ' show-popular' : ' show-all'?>">
  <div class="filter-caption">
            <span>
              <span class="filter-caption-text"><?php echo $element->label?></span>
            </span>
    <span>
              <?php if( !empty($element->notice) ) { ?>
                <span class="question-tooltip css-tooltip tooltip-inside data-tooltip">
                <span class="tooltip" data-tooltip="<?php echo CHtml::encode($element->notice)?>"<?php if (strlen($element->notice) > 4000) echo "style='min-width: 800px'"; ?>></span>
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
</div>