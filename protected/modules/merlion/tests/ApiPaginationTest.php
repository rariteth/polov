<?php

namespace argilla\modules\merlion\tests;


use argilla\modules\merlion\ApiPagination;
use argilla\modules\merlion\ConfigTest;
use argilla\modules\merlion\MerlionProductDataLoader;
use PHPUnit\Framework\TestCase;

class ApiPaginationTest extends TestCase
{
  private $dataSet1 = [
    [1, 2, 3],
    [4, 5, 6],
    [7]
  ];

  private $dataSet2 = [
    [1, 2, 3],
    [4, 5, 6],
  ];

  private $emptyDataSet = [];

  public function test__construct()
  {
/*    $dp = new MerlionProductDataLoader(new ConfigTest());

    foreach($dp->getProducts(['ML020402', 'ML020402']) as $item)
    {

      $e = $item;
    }*/

/*    $closure = \Closure::fromCallable(
      function ($page) {
        return $this->dataSet1[$page];
      });
    $closure->bindTo($this);

    $pagination = new ApiPagination($closure, 1);

    foreach($pagination->getIterator() as $item)
    {

    }*/
  }
}
