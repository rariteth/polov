<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\elements\url;

use argilla\filter\components\elements\FilterElementSlider;
use argilla\filter\components\url\UrlFilterCoder;
use CHtml, Arr;

/**
 * Class FilterElementSlider
 */
class FilterElementUrlSlider extends FilterElementSlider
{
  public function render()
  {
    $value = !empty($this->selected) ? Arr::reset($this->selected) : null;

    echo CHtml::hiddenField($this->name, $value, [
        'id' => CHtml::getIdByName($this->getName()),
        'data-value' => $value,
        'data-template-url' => $this->createUrl(),
        'data-check-amount-url' => \Yii::app()->request->getCurrentFilterUrl(),
      ]
    );
  }

  public function buildItems($items, $state)
  {
    if( \Yii::app()->filter->isElastic() )
    {
      if( isset($items['min']) )
        $this->setMinMaxValue($items['min']);
      if( isset($items['max']) )
        $this->setMinMaxValue($items['max']);

      $this->setSelected($state);
    }
    else
    {
      parent::buildItems($items, $state);
    }
  }

  protected function createUrl()
  {
    /**
     * @var \FilterHttpRequest $request
     */
    $request = \Yii::app()->request;
    $params = $this->getParent()->getState()->toArray();
    unset($params[$this->id]);
    $params[UrlFilterCoder::SLIDER_PREFIX.$this->id] = '%';
    $url = $request->getFilterUrl($params);

    return $url;
  }
}