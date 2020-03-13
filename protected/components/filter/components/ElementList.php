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

  /**
   * Метод необходим для коректной сериализации для кулючей кэша
   * проблема возникает при ображение к фильтру до сериализации ($filter->elements()->getByKey('category_id');)
   */
  public function __sleep()
  {
    return ['elementList'];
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
   * @return FilterElement[]
   */
  public function getAll()
  {
    return $this->elementList;
  }

  /**
   * @param $key
   * @param bool $checkActive
   *
   * @return FilterElement|null
   */
  public function getByKey($key, $checkActive = true)
  {
    return $this->filter()->byIdList([$key], $checkActive)->getOne();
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
    if( !empty($this->elementList) )
      uasort($this->elementList, SortingHelper::sortByPosition());
  }
}