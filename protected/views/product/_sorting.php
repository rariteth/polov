<?php
/**
 * @var ProductController $this
 * @var SActiveRecord $model
 */
?>
<div class="catalogue-page__sorting">
  <?php  if(!$this->pageArchive){?>
  <div class="catalogue-page__sorting-group">
    <span class="catalogue-page__sorting-label">Сортировать по:</span>
    <span class="select-container">
      <?php
      $sortingList = array_filter([
        'default' => 'Порядок. Не важно',
        'price_up' => Yii::t('app', 'Цена по возрастанию'),
        'price_down' => Yii::t('app', 'Цена по убыванию'),
        'action_up' => Yii::t('app', 'Сначала акционные'),
        'novelty_up' => Yii::t('app', 'Сначала новинки'),
      ], function ($value, $key) {

        if( in_array(Yii::app()->request->getParam('icon'), ['novelties', 'discounts'])
            && in_array($key, ['action_up', 'novelty_up']) )
              return false;

        return true;
      }, ARRAY_FILTER_USE_BOTH);
      ?>
      
    <?php $this->widget('FListViewSorting', array(
      'containerClass' => null,
      'dropDownContainerClass' => null,
      'listOfDropDowns' => [[
        'template' => '{input}',
        'items' => $sortingList,
      ]]
    )); ?>
   </span>
  </div>
  <?php }?>

  <?php /*
  <div class="catalogue-page__sorting-group not-small-handheld">
    <span class="catalogue-page__sorting-label">Смотреть по:</span>
    <span class="select-container">
      <?php $this->widget('FListViewPageSize', array(
        'template' => '{input}',
      )); ?>
    </span>
  </div>
 */?>

  <div class="catalogue-page__sorting-group catalogue-page__sorting-group--last only-desktop">
    <span class="catalogue-page__sorting-label">Вид:</span>
    <div class="catalogue-page__view-icons">
      <?php $this->widget('FListViewSkin', array(
        'itemClass' => 'item',
        'tableClass' => 'item--tiles',
        'listClass' => 'item--lines',
        'tableContent' => file_get_contents(dirname(__DIR__, 3) . '/i/view-icon-tiles.svg'),
        'listContent' => file_get_contents(dirname(__DIR__, 3) . '/i/view-icon-lines.svg'),
        'reverse' => true
      ))?>
    </div>
  </div>
  <button class="catalogue-page__mobile-filters-link js-toggle-mobile-filters">Фильтры<span class="counter"><?php echo count($this->getVarProxy()['filter']->getSelectedItems());?></span></button>
</div>