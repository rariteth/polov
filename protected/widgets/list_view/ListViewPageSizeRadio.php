<?php
class ListViewPageSizeRadio extends CWidget
{
  public $htmlOptions = [];

  public $postUrl;

  public function init()
  {
    if( !isset($this->postUrl) )
    {
      if( Yii::app()->request instanceof FilterHttpRequest )
        $this->postUrl = Yii::app()->request->getCurrentFilterUrl();
      else
        $this->postUrl = $this->owner->getActionUrl(true);
    }

    parent::init();
  }

  public function run()
  {
    $systemHtmlOptions = [
      'data-url' => $this->postUrl,
      'autocomplete' => 'off',
      'onChange' => '$.fn.yiiListView.pageSizeHandler(this);',
    ];

    $this->htmlOptions = array_merge($this->htmlOptions, $systemHtmlOptions);

    $items = $this->owner->getPageSizeList();

    echo CHtml::radioButtonList('page-size', $this->owner->getCurrentPageSizeIndex(), $items, $this->htmlOptions);
  }
}