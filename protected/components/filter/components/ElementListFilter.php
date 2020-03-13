<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components;

use argilla\filter\components\ElementList;
use argilla\filter\components\elements\FilterElement;
use argilla\filter\components\elements\FilterElementSlider;

class ElementListFilter
{
  private $elementsList;

  private $filterChain;

  public function __construct(ElementList $elementsList)
  {
    $this->elementsList = $elementsList;
  }

  public function clear()
  {
    $this->filterChain = [];
  }

  /**
   * @param bool $allowWithPropertyShowOne при занчение true будут выбнанны элементы с количеством 1 и установленным свойством showOne
   * @param bool $allowSelected показывать выбранный фильтр в любом случае
   *
   * @return $this
   */
  public function onlyMultipleItems($allowWithPropertyShowOne = true, $allowSelected = true)
  {
    $this->filterChain[] = function ($elements) use ($allowWithPropertyShowOne, $allowSelected)
    {
      $filteredElements =  array_filter($elements, function(FilterElement $element) use ($allowWithPropertyShowOne, $allowSelected)
      {
        if( $element->isSlider() )
        {
          /** @var FilterElementSlider $slider */
          $slider = $element;
          if( $slider->isEmpty() )
            return false;
          else
            return true;
        }

        if( $allowWithPropertyShowOne )
        {
          $minimalAmount = $element->showOne ? 1 : 2;
        }
        else
        {
          $minimalAmount = 1;
        }

        $conditionResult = count($element->getItems()) >= $minimalAmount;

        if( $allowSelected )
          $conditionResult |= $element->isSelected();

        return $conditionResult;
      });

      return $filteredElements;
    };

    return $this;
  }

  public function excludeIdList(array $excludeIdList)
  {
    $this->filterChain[] = function ($elements) use ($excludeIdList) {
      $filteredElements =  array_filter($elements, function(FilterElement $element) use ($excludeIdList) {
        return !(in_array($element->id, $excludeIdList));
      });

      return $filteredElements;
    };

    return $this;
  }

  public function byIdList($idList, $checkActive = true)
  {
    $this->filterChain[] = function ($elements) use ($idList, $checkActive) {
      $filteredElements =  array_filter($elements, function(FilterElement $element) use ($idList, $checkActive) {
        return in_array($element->id, $idList) && ($checkActive ? $this->isActiveElement($element) : 1);
      });

      return $filteredElements;
    };

    return $this;
  }

  public function withoutHidden()
  {
    $this->filterChain[] = function ($elements) {

      $filteredElements =  array_filter($elements, function(FilterElement $element) {
        return !$element->isHidden();
      });

      return $filteredElements;
    };

    return $this;
  }

  public function onlyHidden()
  {
    $this->filterChain[] = function ($elements) {

      $filteredElements =  array_filter($elements, function(FilterElement $element) {
        return $element->isHidden();
      });

      return $filteredElements;
    };

    return $this;
  }

  /**
   * @return FilterElement[]
   */
  public function getAll()
  {
    $elements = $this->elementsList->getAll();

    foreach($this->filterChain as $item)
    {
      $elements = $item($elements);
    }

    return $elements;
  }

  /**
   * FilterElement
   */
  public function getOne()
  {
    $elements = $this->getAll();
    return reset($elements);
  }

  public function inGroup($group)
  {
    $this->filterChain[] = function ($elements) use ($group)  {

      $filteredElements =  array_filter($elements, function(FilterElement $element) use ($group) {
        return in_array($group, $element->getGroups());
      });

      return $filteredElements;
    };

    return $this;
  }

  public function notInGroup($group)
  {
    $this->filterChain[] = function ($elements) use ($group)  {

      $filteredElements =  array_filter($elements, function(FilterElement $element) use ($group) {
        return !in_array($group, $element->getGroups());
      });

      return $filteredElements;
    };

    return $this;
  }

  /**
   * Проверяем есть ли значения в фильтре или в диапазоне сладера
   * @param FilterElement $element
   *
   * @return bool
   */
  protected function isActiveElement(FilterElement $element)
  {
    if( $element->isSlider() )
    {
      /** @var FilterElementSlider $slider */
      $slider = $element;
      if( $slider->isEmpty() )
        return false;
      else
        return true;
    }

    return count($element->getItems()) >= 1;
  }
}