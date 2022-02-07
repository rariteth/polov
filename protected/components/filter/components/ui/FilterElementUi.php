<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\ui;

use argilla\filter\components\elements\FilterElement;
use CHtml, Arr, Yii;

class FilterElementUi
{
  public $cssClassCollapseButton = 'js-toggle-spoiler';

  private $tag = 'fieldset';

  /** @var FilterElement  */
  private $element;

  private $localStorageKey = 'filter';

  private $cssClassCollapsed = 'is-expanded';

  public function __construct(FilterElement $element)
  {
    $this->element = $element;
  }

  public function begin($class)
  {
    $options = ['class' => $class];

    if( $this->element->isSelected() || !$this->element->isCollapsed() )
    {
      $options = Arr::mergeElement($options, ['class' => $this->cssClassCollapsed], ' ');
    }

    $collapseOptions = [
      'data-index' => $this->element->id,
      'data-default-show' => intval($this->element->isCollapsed()),
      'data-storage-key' => $this->localStorageKey,
      'id' => 'filter-fieldset-id-'.$this->element->id
    ];

    $mergedOptions = array_merge($options, $collapseOptions);

    $this->registerScript();

    return CHtml::openTag($this->tag, $mergedOptions);
  }

  public function collapseTogglerClass()
  {
    return ' '.$this->cssClassCollapseButton;
  }

  public function end()
  {
    return CHtml::closeTag($this->tag);
  }

  public function dropdownList($htmlOptions = [], $firstElements = ['' => 'Все'])
  {
    $items = $firstElements;

    $selected = null;
    foreach($this->element->getItems() as $item)
    {
      if( $item->isSelected() )
        $selected = $item->id;

      $items[$item->id] = $item->label;
    }

    return CHtml::dropDownList($this->element->getName(), $selected, $items, $htmlOptions);
  }

  protected function registerScript()
  {
    Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish(Yii::getPathOfAlias('frontend.components.filter.components.ui.assets').'/filterToggle.js'));
  }
}