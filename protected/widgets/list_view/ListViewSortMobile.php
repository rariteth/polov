<?php
/**
 * Class ListViewSortMobile
 * @property ProductController $owner
 */
class ListViewSortMobile extends CWidget
{
  public $targetSortSelector = 'js-sort-click';

  public $items;

  public $htmlOptions = [];

  public function init()
  {
    if( !isset($this->htmlOptions['class']) )
      $this->htmlOptions['class'] = '';
    $this->htmlOptions['class'] .= ' js-sort-mobile';
  }

  public function run()
  {
    $this->registerScript();

    echo CHtml::dropDownList('sort-by', $this->owner->sorting, $this->items, $this->htmlOptions);
  }

  private function registerScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'Script', "
      $('body').on('change', '.js-sort-mobile', function() {
      $('.".$this->targetSortSelector." input[value=' + $(this).val() + ']').trigger('click');
      });
    ");
  }
}