<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\elements\items\url;

use argilla\filter\components\elements\items\FilterElementItem;
use argilla\filter\components\elements\items\FilterElementItemSelected;
use CHtml;
use ViewHelper;
use Yii;

class FilterElementItemUrl extends FilterElementItem
{
  public function render($template = '{labelTitle}&nbsp;{amount}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $paramList = $this->getFilter()->getState()->toArray();
    if( $this->parent->isMultiple() && $this->parent->isSelected() )
    {
      $value = !is_array($paramList[$this->parent->id]) ? [$paramList[$this->parent->id] => $paramList[$this->parent->id]] : $paramList[$this->parent->id];
      $value[$this->id] = $this->id;
      $paramList[$this->parent->id] = $value;
    }
    else
    {
      $paramList[$this->parent->id] = [$this->id => $this->id];
    }

    $this->renderUrl($template, $this->getUrlByParams($paramList), $hintTemplate, $labelOptions);
  }

  public function renderRemoveButton($template = '{labelTitle}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    if( $this instanceof FilterElementItemSelected )
      return;

    if( $this->parent->getDefault() )
      return;

    $paramList = $this->getFilter()->getState()->toArray();
    $this->removeCurrentParam($paramList);

    $this->renderUrl($template, $this->getUrlByParams($paramList), $hintTemplate, $labelOptions);
  }

  protected function renderUrl($template, $url, $hintTemplate, $labelOptions)
  {
    $text = ViewHelper::replace($template, [
      'labelTitle' => $this->getLabel(),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->amount
    ], true);

    echo CHtml::link($text, $url.'#left-filter', $labelOptions);
  }

  protected function getUrlByParams($params)
  {
    return Yii::app()->filter->request->getFilterUrl($params);
  }

  protected function removeCurrentParam(&$paramList)
  {
    unset($paramList[$this->parent->id][$this->id]);

    if( empty($paramList[$this->parent->id]) )
      unset($paramList[$this->parent->id]);
  }
}