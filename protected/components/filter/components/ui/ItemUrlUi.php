<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\ui;

use argilla\filter\components\elements\items\FilterElementItem;
use argilla\filter\components\elements\items\FilterElementItemSelected;
use CHtml;
use ViewHelper;
use Yii;

class ItemUrlUi implements ItemUiInterface
{
  const URL_CSS_CLASS = 'js-filter-url';

  protected $item;

  public function __construct(FilterElementItem $item)
  {
    $this->item = $item;
  }

  public function renderItem($template = '{labelTitle}&nbsp;{amount}', $labelOptions = [], $inputOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $element = $this->item->getParent();
    $paramList = $this->item->getFilter()->getAvailableStateData();
    if( $element->isMultiple() && $element->isSelected() )
    {
      $value = !is_array($paramList[$element->id]) ? [$paramList[$element->id] => $paramList[$element->id]] : $paramList[$element->id];
      $value[$this->item->id] = $this->item->id;
      $paramList[$element->id] = $value;
    }
    else
    {
      $paramList[$element->id] = [$this->item->id => $this->item->id];
    }


    return $this->renderUrl($template, $this->getUrlByParams($paramList), $hintTemplate, $labelOptions);
  }

  public function renderSelectedItem($template, $labelOptions = [], $inputOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    if( $this instanceof FilterElementItemSelected )
      return '';

    if( $this->item->getParent()->isHideDefaultValue() && $this->item->getParent()->getDefault() )
      return '';

    return $this->renderUrl($template, $this->getUrlRemoveItem(), $hintTemplate, $labelOptions);
  }

  public function renderRemoveButton($content, $htmlOptions = [])
  {
    if( $this instanceof FilterElementItemSelected )
      return '';

    if( $this->item->getParent()->getDefault() )
      return '';

    $htmlOptions = \Arr::mergeElement($htmlOptions, ['class' => self::URL_CSS_CLASS]);

    return CHtml::link($content, $this->getUrlRemoveItem(), $htmlOptions);
  }

  protected function renderUrl($template, $url, $hintTemplate, $htmlOptions)
  {
    $text = ViewHelper::replace($template, [
      'labelTitle' => $this->item->getLabel(),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->item->getAmount()
    ], true);

    $htmlOptions = \Arr::mergeElement($htmlOptions, ['class' => self::URL_CSS_CLASS]);

    return CHtml::link($text, $url, $htmlOptions);
  }

  protected function renderHint($hitTemplate = '')
  {
    if( !($hint = $this->item->getHint()) )
      return '';

    return ViewHelper::replace($hitTemplate, [
      'hint' => $hint
    ]);
  }

  protected function getUrlRemoveItem()
  {
    $paramList = $this->item->getFilter()->getAvailableStateData();
    $this->removeCurrentParam($paramList);

    return $this->getUrlByParams($paramList);
  }

  protected function getUrlByParams($params)
  {
    return Yii::app()->filter->request->getFilterUrl($params);
  }

  protected function removeCurrentParam(&$paramList)
  {
    $this->removeDependedParameters($paramList);

    unset($paramList[$this->item->getParent()->id][$this->item->id]);

    if( empty($paramList[$this->item->getParent()->id]) )
      unset($paramList[$this->item->getParent()->id]);
  }

  protected function removeDependedParameters(&$paramList)
  {
    array_walk($paramList, function ($itemIdList, $elementId) use(&$paramList) {
      if(!($element = $this->item->getParent()->parent->elements()->getByKey($elementId)))
        return;
      if(!($parentElementId = $element->getParentFilterElementId()))
       return;

      if($parentElementId == $this->item->getParent()->id)
      {
        unset($paramList[$elementId]);
      }
    });
  }
}