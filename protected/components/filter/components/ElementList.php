<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components;

use argilla\filter\components\ElementListFilter;
use argilla\filter\components\elements\FilterElement;
use SortingHelper;

class ElementList
{
  private $elementList;

  private $filter;

  public function __construct()
  {
    $this->filter = new ElementListFilter($this);
  }

  public function add(FilterElement $element)
  {
    //if( isset($this->elementList[$element->id]) )
    // new ElementExistsAlready();

    $this->elementList[$element->id] = $element;
  }

  /**
   * @param FilterElement[] $elements
   */
  public function addArray(array $elements)
  {
    foreach($elements as $element)
    {
      $this->add($element);
    }
  }

  public function removeElement($elementId)
  {
    //if( !isset($this->elementList[$element->id]) )
    // new ElementDontExists();

    unset($this->elementList[$elementId]);
  }

    /**
     * @param $elementId
     * @return FilterElement|null
     */
  public function get($elementId)
  {
      return (isset($this->elementList[$elementId]) ? $this->elementList[$elementId] : null);
  }

  /**
   * @return FilterElement[]
   */
  public function getAll()
  {
    return $this->elementList;
  }

  /**
   * @return ElementListFilter
   */
  public function filter()
  {
    $this->filter->clear();
    return $this->filter;
  }

  public function sort()
  {
    uasort($this->elementList, SortingHelper::sortByPosition());
  }

  public function getAllChildrenDeep($elementId)
  {
      $ret = [];

      foreach ($this->elementList as $element)
      {
          if ($element->parentElementId == $elementId)
          {
              $ret = array_merge(
                  $ret,
                  [$element->id],
                  $this->getAllChildrenDeep($element->id)
              );
          }
      }

      return $ret;
  }
}