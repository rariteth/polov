<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterElementItemUrl extends FilterElementItem
{
  public function render($template = '{labelTitle}&nbsp;{amount}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $text = ViewHelper::replace($template, [
      'labelTitle' => $this->getLabel(),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->amount
    ], true);

    echo CHtml::link($text, $this->getUrlByParams($this->getParamList()), $labelOptions);
  }

  public function renderRemoveButton($content, $htmlOptions = array())
  {
    if( $this instanceof FilterElementItemSelected )
      return;

    if( $this->parent->getDefault() )
      return;

    $paramList = $this->getParamList();
    unset($paramList[$this->parent->id]);
    echo CHtml::link($content, $this->getUrlByParams($paramList), $htmlOptions);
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

  protected function getParamList()
  {
    return Arr::mergeAssoc($this->getFilter()->getState()->toArray(), [$this->parent->id => $this->id]);
  }
}