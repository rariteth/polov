<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 * @property ProductController $owner
 */
class FListViewSorting extends CWidget
{
  public $containerClass = 'sort-item';

  public $dropDownContainerClass = 'sort-item';

  public $listId = 'product_list';

  public $listOfDropDowns;

  public function init()
  {
    if( is_null($this->listOfDropDowns) )
    {
      $this->listOfDropDowns = [[
        'template' => '{input}',
        'items' => [
          'Сортировка',
          'Не важно',
          'popular_up' => Yii::t('app', 'Сначала популярные'),
          'price_up' => Yii::t('app', 'По возрастанию цены'),
          'price_down' => Yii::t('app', 'По убыванию цены'),
        ],
        'options' => [0 => ['disabled' => true, 'selected' => true]]
      ]
      ];
    }

    parent::init();
  }

  public function run()
  {
    foreach($this->listOfDropDowns as $dropDownData)
    {
      echo ViewHelper::replace($dropDownData['template'], [
        'input' => $this->renderInput($dropDownData)
      ], true);
    }
  }

  private function renderInput($dropDownData)
  {
    $html = '';

    if( isset($this->containerClass) )
      $html .= CHtml::openTag('div', ['class' => $this->containerClass]);

    if( $this->dropDownContainerClass )
      $html .= CHtml::tag('div', ['class' => $this->dropDownContainerClass], $this->renderDropDown($dropDownData));
    else
      $html .= $this->renderDropDown($dropDownData);

    if( isset($this->containerClass) )
      $html .= CHtml::closeTag('div');

    return $html;
  }

  private function renderDropDown(array $dropDown)
  {
    $htmlOptions = [
      'autocomplete' => 'off',
      'data-list-id' => $this->listId,
      'data-expandToItemText' => true,
      'onChange' => '$.fn.yiiListView.sortingHandler(this)',
    ];

    if( isset($dropDown['options']) )
      $htmlOptions['options'] = $dropDown['options'];

    if( isset($dropDown['htmlOptions']) )
      $htmlOptions = array_merge($htmlOptions, $dropDown['htmlOptions']);

    return CHtml::dropDownList(false, $this->owner->sorting, $dropDown['items'], $htmlOptions);
  }
}