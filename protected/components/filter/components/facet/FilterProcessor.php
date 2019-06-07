<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\facet;

use argilla\filter\components\elements\FilterElement;
use argilla\filter\components\FilterState;
use Arr;
use CComponent;

class FilterProcessor extends CComponent
{
  /**
   * @var FilterState
   */
  private $state;

  /**
   * @var FilterElement[]
   */
  private $elements;

  /**
   * @var array
   */
  private $selectedData = array();

  /**
   * @var array
   */
  private $selectedIds;

  /**
   * @var array
   */
  private $mask;

  /**
   * @param FilterState $state
   * @param FilterElement[] $elements
   */
  public function __construct(FilterState $state, array $elements)
  {
    $this->state = $state;
    $this->elements = $elements;
  }

  public function getSelectedIds()
  {
    return array_unique($this->selectedIds);
  }

  public function isStateEmpty()
  {
    return !$this->state->isSelected();
  }

  public function init()
  {
    $this->selectedIds = $this->findSelectedIdList();
  }

  /**
   * @param string $elementId
   * @param string $itemId
   *
   * @return mixed|string
   */
  public function prepare($elementId, $itemId)
  {
    $itemId = $this->prepareValue($elementId, $itemId);
    return $itemId;
  }

  /**
   * @param string $elementId
   */
  public function setSelectedMask($elementId)
  {
    $selectedDataMask = $this->selectedData;
    unset($selectedDataMask[$elementId]);
    $this->mask = $selectedDataMask;
  }

  public function getSelectedData()
  {
    return $this->selectedData;
  }

  /**
   * @param $elementId
   * @param $itemId
   * @param array $currentItemIdList
   *
   * @return int
   */
  public function calcAmount($elementId, $itemId, $currentItemIdList)
  {
    if( !$this->isSelected($elementId) || $this->isSelected($elementId, $itemId) )
    {
      $amount = $this->calcSelectedItemAndUnselectedElement($elementId, $itemId, $currentItemIdList);
    }
    else if( $this->isSelected($elementId)  )
    {
      $amount = $this->calcSelectedElementAndUnselectedItem($elementId, $itemId, $currentItemIdList);
    }
    else
    {
      return null;
    }

    return $amount;
  }

  /**
   * @param $elementId
   * @param $itemId
   * @param $productId
   */
  public function collectSelectedData($elementId, $itemId, $productId)
  {
    if( !$this->isSelected($elementId) && $this->state->isSelected($elementId) )
    {
      $this->selectedData[$elementId] = array();
    }

    if( $this->state->isSelected($elementId, $itemId) )
    {
      $this->selectedData[$elementId][$itemId][] = $productId;
    }
  }

  protected function calcSelectedItemAndUnselectedElement($elementId, $itemId, $currentItemIdList)
  {
    if( !$this->isSelected($elementId) )
    {
      $notCountedIds = $this->getMergedMask($elementId, $itemId, $currentItemIdList);
      //$notCountedIds = $this->getMergedMaskUnselected($elementId, $itemId, $currentItemIdList);
    }
    else
    {
      $notCountedIds = $this->getMergedMask($elementId, $itemId, $currentItemIdList);
    }

    if( $notCountedIds !== null )
    {
      return $this->getAmount($this->selectedIds, $currentItemIdList);
    }

    return 0;
  }

  protected function calcSelectedElementAndUnselectedItem($elementId, $itemId, $currentItemIdList)
  {
    // Возможны проблемы (этот блок закоментировать)
    if( $this->elements[$elementId]->isMultiple() )
    {
      $notCountedIds = $this->getMergedMask($elementId, $itemId, $currentItemIdList);
    }
    else
    {
      $notCountedIds = $this->getMergedMaskUnselected($elementId, $itemId, $currentItemIdList);
    }
    // этот раскоментировать
    //$notCountedIds = $this->getMergedMask($elementId, $itemId, $currentItemIdList);

    if( $notCountedIds !== null )
    {
      return $this->getAmount($notCountedIds, $currentItemIdList);
    }

    return 0;
  }

  protected function getAmount($notCountedIds, $currentItemIdList)
  {
    if( !empty($notCountedIds) )
    {
      return count(array_intersect($currentItemIdList, $notCountedIds));
    }

    return count($currentItemIdList);
  }

  /**
   * @param $elementId
   * @param null $itemId
   *
   * @return bool
   */
  private function isSelected($elementId, $itemId = null)
  {
    if( !isset($itemId) )
    {
      return isset($this->selectedData[$elementId]);
    }
    else
    {
      return isset($this->selectedData[$elementId][$itemId]);
    }
  }

  /**
   * @param $elementId
   * @param $itemId
   * @param array $productIds
   *
   * @return array
   */
  private function getMergedMask($elementId, $itemId, $productIds)
  {
    foreach($this->mask as $selectedItems)
    {
      $merged = array();

      foreach($selectedItems as $selectedProductIds)
      {
        if( $intersection = array_intersect($productIds, $selectedProductIds) )
        {
          $merged = array_merge($merged, $intersection);
        }
        else
        {
          $this->correctSelectedIds($elementId, $itemId, $productIds);

          return null;
        }
      }
    }

    return isset($merged) ? $merged : array();
  }

  /**
   * @param $elementId
   * @param $itemId
   * @param array $productIds
   *
   * @return array
   */
  private function getMergedMaskUnselected($elementId, $itemId, $productIds)
  {
    foreach($this->mask as $selectedItems)
    {
      foreach($selectedItems as $selectedProductIds)
      {
        if( !isset($selectedIntersection) )
        {
          $selectedIntersection = $selectedProductIds;
        }
        else
        {
          $selectedIntersection = array_intersect($selectedIntersection, $selectedProductIds);
        }
      }

      if( !isset($intersection) )
      {
        $intersection = isset($selectedIntersection) ? $selectedIntersection : [];
      }
      else
      {
        $intersection = array_intersect($intersection, $selectedIntersection);
      }
    }

    if( isset($intersection) && empty(array_intersect($intersection, $productIds)) )
    {
      return null;
    }

    return isset($intersection) ? $intersection : array();
  }

  /**
   * @param $elementId
   * @param $itemId
   * @param array $productIds
   */
  private function correctSelectedIds($elementId, $itemId, $productIds)
  {
    if( $this->isSelected($elementId, $itemId) )
    {
      $this->selectedIds = array_diff($this->selectedIds, $productIds);
    }
  }

  /**
   * @return array
   */
  private function getMergedSelectedData()
  {
    $mergedSelectedData = array();

    foreach($this->selectedData as $elementId => $values)
    {
      if( $element = Arr::get($this->elements, $elementId) )
      {
        $selectedIds = array();

        foreach($values as $ids)
        {
          //$this->getMergeType() === self::MERGE_TYPE_MULTIPLY_AND ? array_intersect($selectedIds, $ids) : array_merge($selectedIds, $ids);
          $selectedIds = array_merge($selectedIds, $ids);
        }

        $mergedSelectedData[$elementId] = $selectedIds;
      }
    }

    return $mergedSelectedData;
  }

  /**
   * @param $elementId
   * @param $value
   *
   * @return mixed
   */
  private function prepareValue($elementId, $value)
  {
    if( isset($this->elements[$elementId]) )
    {
      $value = $this->elements[$elementId]->prepareAvailableValue($value);
    }

    return $value;
  }

  /**
   * @return array
   */
  private function findSelectedIdList()
  {
    foreach($this->getMergedSelectedData() as $values)
    {
      $selectedIds = !isset($selectedIds) ? $values : array_intersect($selectedIds, $values);
    }

    return !isset($selectedIds) ? array() : $selectedIds;
  }
}