<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\elements;

use argilla\filter\components\Filter;
use JsonSerializable, CHtml, Arr;

/**
 * Class FilterElementSlider
 */
class FilterElementSlider extends FilterElementRange implements JsonSerializable
{
  public $itemClass = 'argilla\\filter\\components\\elements\\items\\FilterElementItemSlider';

  public $borderRange = 0;

  public $step = 100;

  /**
   * @var bool $roundEndLabel - добвить 1 к значению не кратному 100 (пример: 9999 - 10000)
   */
  public $roundEndLabel = true;

  protected $minValue;

  protected $maxValue;

  protected $ranges;

  public function init(Filter $parent)
  {
  }

  public function render()
  {
    $value = !empty($this->selected) ? Arr::reset($this->selected) : null;

    return CHtml::hiddenField($this->name, $value, [
        'id' => CHtml::getIdByName($this->getName()),
        'data-value' => $value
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

  public function prepareAvailableValue($value)
  {
    $normalized = $this->normalizeValue($value);
    $this->setMinMaxValue($normalized);

    return $this->getValueIndex($normalized);
  }

  public function getSelectedMin($range = 0)
  {
    if( !empty($this->selected) )
      $selected = $this->normalizeValue(explode("-", Arr::reset($this->selected))[0]);

    if( !isset($selected) )
      $selected = $this->getMinValue($range);

    return $selected;
  }

  public function getSelectedMax($range = 0)
  {
    if( !empty($this->selected) )
      $selected = $this->normalizeValue(explode("-", Arr::reset($this->selected))[1]);

    if( !isset($selected) )
      $selected = $this->getMaxValue($range);

    return $selected;
  }

  public function getMinValue($range = 0)
  {
    $range = $range ? $range : $this->borderRange;

    return $this->minValue - ($range ? $this->minValue % $range : 0);
  }

  public function getMaxValue($range = 0)
  {
    $range = $range ? $range : $this->borderRange;

    return $this->maxValue + (($range && $this->maxValue % $range) ? $range - $this->maxValue % $range : 0);
  }

  public function jsonSerialize()
  {
    return array(
      $this->getMinValue(),
      $this->getMaxValue(),
      $this->getSelectedMin(),
      $this->getSelectedMax(),
      intval($this->getStep()),
    );
  }

  public function isEmpty()
  {
    return empty($this->maxValue) && empty($this->minValue) || ($this->maxValue == $this->minValue);
  }

  /**
   * @return array
   */
  public function getRanges()
  {
    if( !isset($this->ranges) )
    {
      $this->ranges = array();

      if( $this->parent->getState()->isSelected($this->id) )
      {
        $this->ranges = array(explode('-', Arr::reset($this->parent->getState()->offsetGet($this->id))));
      }
    }

    return $this->ranges;
  }

  protected function setMinMaxValue($value)
  {
    if( $this->minValue === null )
      $this->minValue = $value;

    if( $value > 0 )
      $this->minValue = min($this->minValue, $value);

    $this->maxValue = max($this->maxValue, $value);
  }

  protected function getStep()
  {
    $diff = $this->getMaxValue() - $this->getMinValue();

    $step = preg_match('/(\d+)%/', $this->step, $matches) ? intval($diff * $matches[1] / 100) : $this->step;

    return $step >= $diff ? $diff : $step;
  }
}