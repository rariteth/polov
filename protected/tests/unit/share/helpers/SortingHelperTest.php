<?php


class SortingHelperTest extends \PHPUnit\Framework\TestCase
{

  public function testSortByPositionName()
  {
    $data = [
      ['position' => 20, 'name' => 'a'],
      ['position' => 10, 'name' => 'a'],
      ['position' => 30, 'name' => 'b'],
      ['position' => 30, 'name' => 'a'],
      ['position' => null, 'name' => 'c'],
      ['position' => null, 'name' => 'a'],
    ];

    $expectResult = [
      ['position' => 10, 'name' => 'a'],
      ['position' => 20, 'name' => 'a'],
      ['position' => 30, 'name' => 'a'],
      ['position' => 30, 'name' => 'b'],
      ['position' => null, 'name' => 'a'],
      ['position' => null, 'name' => 'c'],
    ];

    $this->assertNotEquals($expectResult, $data);

    usort($data, SortingHelper::sortByPositionName());

    $this->assertEquals($expectResult, $data);
  }
}
