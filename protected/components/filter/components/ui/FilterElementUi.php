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
  private $tag = 'div';

  private $element;

  private $localStorageKey = 'filter';

  private $cssClassCollapsed = 'is-collapsed';

  private $cssClassCollapseButton = 'js-toggle-filters-group';

  public function __construct(FilterElement $element)
  {
    $this->element = $element;
  }

  public function begin($class, $collapsedDefault = false)
  {
    $options = ['class' => $class];

    if( $collapsedDefault )
    {
      $options = Arr::mergeElement($options, ['class' => $this->cssClassCollapsed], ' ');
    }

    $collapseOptions = [
      'data-index' => $this->element->id,
      'data-default-show' => !intval($collapsedDefault),
      'data-storage-key' => $this->localStorageKey
    ];

    $mergedOptions = array_merge($options, $collapseOptions);

    $this->registerScript();

    return CHtml::openTag($this->tag, $mergedOptions);
  }

  public function collapseTogglerClass()
  {
    return ' '.$this->cssClassCollapseButton;
  }

  /*  public function collapseToggler($htmlOptions = [], $content = '', $tag = 'div')
  {
    return CHtml::tag($tag, $htmlOptions, $content);
  }*/

  public function end()
  {
    return CHtml::closeTag($this->tag);
  }


  protected function registerScript()
  {
    Yii::app()->clientScript->registerScriptFile(Yii::app()->assetManager->publish(Yii::getPathOfAlias('frontend.components.filter.components.ui.assets').'/filterToggle.js'));
  }
}