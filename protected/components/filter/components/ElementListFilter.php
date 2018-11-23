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

  public function byIdList($idList)
  {
    $this->filterChain[] = function ($elements) use ($idList) {
      $filteredElements =  array_filter($elements, function(FilterElement $element) use ($idList) {
        return in_array($element->id, $idList);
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

/*
$excludeIds = CMap::mergeArray($excludeIds, $this->hideElements);

return array_filter($this->elements, function(FilterElement $element) use ($excludeIds, $onlyMultiItems) {
//      $isNotExclude = !(in_array($element->id, $excludeIds) || in_array($element->key, $excludeIds));
      $minimalAmount = $onlyMultiItems && !$element->showOne ? 1 : 0;
      $allowedByAmount = count($element->getItems()) > $minimalAmount;

      return $isNotExclude && ($allowedByAmount || $element->isSelected()) && !$element->isHidden();
    });  */
}