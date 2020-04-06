<?php

namespace argilla\core\arr;

class ArrayFilterChain implements ArrayFilterInterface
{
  private $filterList;

  public function __construct(array $filterList = null)
  {
    $this->filterList = $filterList;

    if( empty($this->filterList) )
      $this->filterList = [];
  }

  public function addFilter(ArrayFilterInterface $filter)
  {
    $this->filterList[] = $filter;
  }

  public function filter(array &$array): void
  {
    array_walk($this->filterList, function (ArrayFilterInterface $filter) use(&$array) {
      $filter->filter($array);
    });
  }
}