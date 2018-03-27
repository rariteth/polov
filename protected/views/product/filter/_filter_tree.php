<?php
/**
 * @var \argilla\filter\components\Filter $filter
 * @var integer $counter
 */
?>
<?php if( $country = $filter->elements()->getByKey('country_id', false) ) {?>

  <?php $region = $filter->elements()->getByKey('region_id', false)?>
  <?php $district = $filter->elements()->getByKey('district_id', false)?>
  <div class="filters--group is-collapsed" data-index="<?php echo $country->id;?>" data-default-show="<?php echo $counter <= 3 ? 1 : 0;?>" data-storage-key="filter">
    <div class="filters-group--caption">
Регион
      <?php // <a href="#param-description-popup" class="filters-group--hint js-ajax-overlay"></a> ?>
      <span class="filters-group--toggler js-toggle-filters-group"></span>
    </div>
    <div class="filters-group--body<?php if ($country->isShowPopular() ) echo ' has-popular-items'?>">
      <div class="countries-group">
        <?php foreach($country->getItems() as $item) {?>
            <div class="checkbox-item<?php if ($item->isSelected()) echo ' is-checked' ?><?php echo $item->isPopular() ? ' popular' : ''?>" data-order="<?php echo $item->getPopularPosition()?>">
              <?php
              if( $item->isSelected() )
                $item->renderRemoveButton('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', ['class' => 'checkbox js-checkbox is-checked']);
              else
                $item->render('{labelTitle}&nbsp;<span class="text-right">({amount})</span>', [], ['class' => 'checkbox js-checkbox'], '');
              ?>
              <?php if( $item->isSelected() ) {?>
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
              <?php }?>
            </div>
        <?php }?>
        <?php if ( $country->isShowPopular() ) {?>
          <div class="checkbox-item long-list-toggler js-toggle-long-list"><span class="collapsed-text">Все</span><span class="expanded-text">Свернуть</span></div>
        <?php }?>
      </div>
    </div>
  </div>
<?php }?>
