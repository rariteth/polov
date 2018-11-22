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
use Arr;
use CHtml;
use FilterHttpRequest;
use ViewHelper;
use Yii;

class FilterElementItemUrl extends FilterElementItem
{
  public function render($template = '{labelTitle}&nbsp;{amount}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $paramList = Arr::mergeAssoc($this->getFilter()->getState()->toArray(), [$this->parent->id => [$this->id => $this->id]]);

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

  public function renderAnd($template = '{labelTitle}&nbsp;{amount}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $list = $this->getFilter()->getState()->toArray();

    $value = !is_array($list[$this->parent->id]) ? [$list[$this->parent->id] => $list[$this->parent->id]] : $list[$this->parent->id];
    $value[$this->id] = $this->id;

    $list[$this->parent->id] = $value;

    $this->renderUrl($template, $this->getUrlByParams($list), $hintTemplate, $labelOptions);
  }

  protected function renderUrl($template, $url, $hintTemplate, $labelOptions)
  {
    $text = ViewHelper::replace($template, [
      'labelTitle' => $this->getLabel(),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->amount
    ], true);

    echo CHtml::link($text, $url, $labelOptions);
  }

  protected function getUrlByParams($params)
  {
    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->request;
    $url = $request->getFilterUrl($params);

    return $url;
  }

  protected function removeCurrentParam(&$paramList)
  {
    unset($paramList[$this->parent->id][$this->id]);

    if( empty($paramList[$this->parent->id]) )
      unset($paramList[$this->parent->id]);
  }
}