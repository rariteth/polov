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
        'data-template-url' => \Yii::app()->filter->request->createUrlTemplate($this->getParent(), $this->id),
        'data-check-amount-url' => \Yii::app()->filter->request->getCurrentFilterUrl(),
      ]
    );
  }
}