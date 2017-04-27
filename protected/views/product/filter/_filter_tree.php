<?php
/**
 * @var Filter $filter
 */
?>
<?php if( $country = $filter->getElementByKey('country_id', false) ) {?>

  <?php $region = $filter->getElementByKey('region_id', false)?>
  <?php $district = $filter->getElementByKey('district_id', false)?>
  <div class="filters--group">
    <div class="filters-group--caption">
Регион
      <a href="#" class="filters-group--hint js-ajax-overlay"></a>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body">
      <div class="countries-group">
        <?php foreach($country->getItems() as $item) {?>
          <?php if( $item->isSelected() && $region ) {?>
            <div class="checkbox-item has-items">
                <div class="subitems-toggler js-toggle-filter-subitems"></div>
                 <?php $item->renderRemoveButton('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', ['class' => 'checkbox js-checkbox is-checked']);?>
                <?php foreach($region->getItems() as $regionItem) {?>
                  <div class="checkbox-item">
                    <?php if( $regionItem->isSelected() ) {?>
                      <?php $regionItem->renderRemoveButton('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', ['class' => 'checkbox js-checkbox is-checked']);?>
                      <?php foreach($district->getItems() as $districtItem) {?>
                        <div class="checkbox-item">
                          <?php
                          if( $districtItem->isSelected() )
                            $districtItem->renderRemoveButton('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', ['class' => 'checkbox js-checkbox is-checked']);
                          else
                            $districtItem->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'checkbox js-checkbox'], '');
                          ?>
                        </div>
                      <?php }  ?>
                    <?php } else $regionItem->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'checkbox js-checkbox'], '');?>
                  </div>
                <?php }?>
            </div>
          <?php } else {?>
            <div class="checkbox-item">
              <?php $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'checkbox js-checkbox'], '');?>
            </div>
          <?php }?>
        <?php }?>
        <div class="checkbox-item long-list-toggler js-toggle-long-list"><span class="collapsed-text">Все</span><span class="expanded-text">Свернуть</span></div>
      </div>
    </div>
  </div>
<?php }?>