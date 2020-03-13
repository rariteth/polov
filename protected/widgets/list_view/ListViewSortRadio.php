<?php
/**
 * Class ListViewSortRadio
 * @property ProductController $owner
 */
class ListViewSortRadio extends CWidget
{
  public $productListId = 'product_list';

  public $items;

  public $htmlOptions = [];

  public function init()
  {
    if( !isset($this->htmlOptions['labelOptions']['class']) )
      $this->htmlOptions['labelOptions']['class'] = '';
    $this->htmlOptions['labelOptions']['class'] .= ' js-sort-click';
  }

  public function run()
  {
    $this->registerScript();

    $systemHtmlOptions = [
      'autocomplete' => 'off',
      'data-list-id' => $this->productListId,
      'data-expandToItemText' => true,
      'onChange' => '$.fn.yiiListView.sortingHandler(this)',
    ];

    $this->htmlOptions = array_merge($this->htmlOptions, $systemHtmlOptions);

    echo CHtml::radioButtonList('sort-by', $this->owner->sorting, $this->items, $this->htmlOptions);
  }

  private function registerScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'Script', "
      $('body').on('yiiListViewUpdated', function() {
        $('.js-radio input').trigger('initRadio');
      });
    ");
  }
}