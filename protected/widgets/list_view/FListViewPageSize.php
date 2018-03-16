<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 * @property ProductController $owner
 */
class FListViewPageSize extends CWidget
{
  public $label = 'Показывать по:';

  public $labelClass = 'sort-label';

  public $labelTag = 'div';

  public $template = '{label}{input}';

  /**
   * @var string $defaultItem Первый элемент списка вместо label
   */
  public $defaultItem;

  public $defaultItemOptions = [
    'disabled' => true,
    'selected' => false
  ];

  public $postUrl;

  private $inputCssClass = 'js-page-size-widget';

  const DEFAULT_ITEM_INDEX = '-1';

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
    echo ViewHelper::replace($this->template, [
      'label' => CHtml::tag($this->labelTag, ['class' => $this->labelClass], Yii::t('app', $this->label)),
      'input' => $this->renderDropDown()
    ], true);
  }

  private function renderDropDown()
  {
    $items = !empty($this->defaultItem) ? [self::DEFAULT_ITEM_INDEX => Yii::t('app', $this->defaultItem)] : [];
    $items = CMap::mergeArray($items, $this->owner->getPageSizeList());

    $htmlOptions = [
      'class' => $this->inputCssClass,
      'data-url' => $this->postUrl,
      'autocomplete' => 'off'
    ];
    if( !empty($this->defaultItemOptions) )
      $htmlOptions['options'][self::DEFAULT_ITEM_INDEX] = $this->defaultItemOptions;

    $out = CHtml::dropDownList(
      false,
      $this->owner->getCurrentPageSizeIndex(),
      $items,
      $htmlOptions
    );

    Yii::app()->clientScript->registerScript(__CLASS__."#".$this->getId(), "
      $('body').on('change', '.".implode('.', explode(' ', $this->inputCssClass))."', function(e){
        $.fn.yiiListView.pageSizeHandler(this);
      });
    ", SClientScript::POS_LOAD);

    return $out;
  }
}