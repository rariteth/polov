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
use argilla\filter\components\elements\url\FilterElementUrl;
use Arr;
use CHtml;
use FilterHttpRequest;
use ViewHelper;
use Yii;

class FilterElementItemUrl extends FilterElementItem
{
  public function render($template = '{labelTitle}&nbsp;{amount}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $this->renderUrl($template, $this->getUrlByParams($this->getParamList()), $hintTemplate, $labelOptions);
  }

  public function renderRemoveButton($template = '{labelTitle}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    if( $this instanceof FilterElementItemSelected )
      return;

    if( $this->parent->getDefault() )
      return;

    $paramList = $this->getParamList();
    unset($paramList[$this->parent->id]);


    foreach ($this->parent->getAllChildrenDeep() as $elementId)
    {
        unset($paramList[$elementId]);
    }

    $this->renderUrl($template, $this->getUrlByParams($paramList), $hintTemplate, $labelOptions);
  }

  protected function renderUrl($template, $url,$hintTemplate, $labelOptions)
  {
    $text = ViewHelper::replace($template, [
      'labelTitle' => $this->getLabel(),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->amount
    ], true);

    echo CHtml::link($text, $url, $labelOptions);
  }

  protected function getUrlByParams($params, $alternativeRoute = null)
  {
    /**
     * @var FilterHttpRequest $request
     */
    $request = Yii::app()->request;
    $url = $request->getFilterUrl($params, $alternativeRoute);

    return $url;
  }

  protected function getParamList()
  {
    return Arr::mergeAssoc($this->getFilter()->getState()->toArray(), [$this->parent->id => $this->id]);
  }
  
  public function getAlternativeUrl($alternativeRoute = null)
  {
    return  $this->getUrlByParams($this->getParamList(), $alternativeRoute)  ;
  }
  
}