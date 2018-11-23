<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.filter
 */
namespace argilla\filter\components;

use argilla\filter\components\storage\InterfaceStateStorage;
use argilla\filter\components\storage\SessionStateStorage;

use Yii, CComponent, Arr;

Yii::import('frontend.share.helpers.Arr');
/**
 * Class FilterState
 */
class FilterState extends CComponent
{
  /**
   * @var array
   */
  private $state = array();

  /**
   * @var bool
   */
  private $useSession = false;

  /**
   * @var bool
   */
  private $amountOnly = false;

  /**
   * @var InterfaceStateStorage
   */
  private $stateStorage;

  /**
   * @param InterfaceStateStorage $stateStorage
   */
  public function __construct($stateStorage)
  {
    if( $stateStorage instanceof SessionStateStorage)
      $this->useSession = true;

    $this->stateStorage = $stateStorage;

    $this->load();
  }

  /**
   * @param $offset
   *
   * @return bool
   */
  public function offsetExists($offset)
  {
    return isset($this->state[$offset]);
  }

  /**
   * @param $offset
   *
   * @return null
   */
  public function offsetGet($offset)
  {
    return $this->offsetExists($offset) ? $this->state[$offset] : null;
  }

  /**
   * @param array $state
   */
  public function setState(array $state)
  {
    $this->state = $state;
    $this->formatState();

    if( $this->useSession )
    {
      $this->save();
    }
  }

  public function addElementState($element, $value)
  {
    $this->state[$element] = $value;
    $this->formatState();
  }

  /**
   * @param array $state
   */
  public function append(array $state)
  {
    $this->setState(Arr::mergeAssoc($this->state, $state));
  }

  /**
   * @return array
   */
  public function load()
  {
    $this->setState($this->stateStorage->getState());

    return $this->state;
  }

  public function save()
  {
    $this->stateStorage->setState($this->state);
  }

  /**
   * @param $elementId
   */
  public function remove($elementId)
  {
    unset($this->state[$elementId]);
  }

  /**
   * @return bool
   */
  public function isAmountOnly()
  {
    return $this->amountOnly;
  }

  public function isEmpty()
  {
    return empty($this->state);
  }

  public function isSelected($elementId = null, $itemId = null)
  {
    if( !isset($elementId) && !isset($itemId) )
    {
      return !empty($this->state);
    }
    elseif( !isset($itemId) )
    {
      return isset($this->state[$elementId]);
    }
    else
    {
      return isset($this->state[$elementId][$itemId]);
    }
  }

  public function processState($filterKey)
  {
    // Параметры слайдера
    $params = Yii::app()->request->getParam($filterKey, []);

    if( Yii::app()->request instanceof \FilterHttpRequest)
    {
      // Объединяем парамтеры слайдера с выбранными параметрами фильтра
      $params = Arr::mergeAssoc(Yii::app()->request->getUrlParams(), $params);
    }

    if( $submit = Arr::cut($params, 'submit') )
    {
      if( $submit === 'amount' )
      {
        $this->useSession = false;
        $this->amountOnly = true;
      }

      $this->setState($params);
    }
  }

  /**
   * @return array
   */
  public function toArray()
  {
    return $this->state;
  }

  private function formatState()
  {
    foreach($this->state as $parameterId => $values)
    {
      if( empty($values) && $values !== '0' )
      {
        unset($this->state[$parameterId]);
      }
      elseif( !is_array($values) )
      {
        $this->state[$parameterId] = array($values => $values);
      }
      elseif( is_array($values) )
      {
        $this->state[$parameterId] = array();

        foreach($values as $value)
        {
          $this->state[$parameterId][$value] = $value;
        }
      }
    }
  }
}