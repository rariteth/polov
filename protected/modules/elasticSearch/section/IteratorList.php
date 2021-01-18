<?php

namespace argilla\elasticSearch\section;

use argilla\elasticSearch\common\iterator\DocumentIteratorInterface;
use IteratorAggregate;

class IteratorList implements DocumentIteratorInterface, IteratorAggregate
{
  protected $iteratorList;

  public function addIterator($iterator)
  {
    $this->iteratorList[] = $iterator;
  }

  public function getIterator()
  {
    $generator = (function() {
      foreach($this->iteratorList as $item)
      {
        foreach($item as $subItem)
        {
          yield $subItem;
        }
      }
    })();

    return $generator;
  }

  public function count(): int
  {
    $count = 0;
    foreach($this->iteratorList as $item)
    {
      $count += $item->count();
    }

    return $count;
  }

}