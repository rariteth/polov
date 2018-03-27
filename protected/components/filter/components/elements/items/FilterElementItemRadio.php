<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements\items;

use CMap, CHtml;

class FilterElementItemRadio extends FilterElementItem
{
  protected function renderInput($htmlOptions = array())
  {
    $htmlOptions = CMap::mergeArray($htmlOptions, array(
      'id' => $this->cssId,
      'value' => $this->id,
      'class' => 'hidden'
    ));

    return CHtml::radioButton($this->name, $this->isSelected(), $htmlOptions);
  }
}