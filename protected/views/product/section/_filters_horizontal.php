<?php
/**
 * @var ProductController $this
 * @var Filter $filter
 */
?>
<!--<div class="catalogue-sort-block wrapper normal-m">
  <div class="sort-item">
    <span class="price-inp-label">Цена от</span> <input class="inp price-inp" value="0" />
    <span class="price-inp-label">до</span> <input class="inp price-inp" value="1000000" /> <span class="price-inp-label">руб.</span>
  </div>

  <div class="sort-item gray-select">
    <select>
      <option selected disabled>Сортировка</option>
      <option>Сначала дешевые</option>
      <option>Сначала популярные</option>
    </select>
  </div>

  <div class="sort-item gray-select">
    <select>
      <option selected disabled>Показывать по</option>
      <option>12</option>
      <option>24</option>
      <option>36</option>
    </select>
  </div>

  <a href="" class="btn black-btn p15btn s14 show-more-btn">Показать популярные фильтры</a>
</div>-->

<?php if( isset($filter) ) { ?>
  <?php echo $filter->render->begin($this->createUrl('product/selection'));?>
  <?php $filter->render->registerOnChangeScript(true, 'product_list')?>
  <div class="catalogue-selection-block">
    <div class="wrapper">
      <div class="items-container">
        <?php foreach($filter->getElementsByKeys(array('price', 'type_id', 'category_id')) as $element) { ?>
        <div class="selection-item gray-select">
          <select name="<?php echo $element->name?>">
            <option selected disabled><?php echo $element->label?></option>
            <?php foreach($element->getItems() as $item) { ?>
              <?php echo CHtml::tag('option', CMap::mergeArray(array('id' => $item->cssId, 'value' => $this->id), $item->isSelected() ? array('selected' => 'selected') : array()), $item->getLabel());?>
            <?php } ?>
          </select>
        </div>
        <?php } ?>

        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
        <div class="selection-item dummy"></div>
      </div>

      <a href="#" id="left-filter-submit" class="btn white-contour-btn thick-border p15btn s14 clear-btn js-clear-filters">Подобрать</a>
    </div>
  </div>
  <?php echo $filter->render->end();?>
<?php } ?>