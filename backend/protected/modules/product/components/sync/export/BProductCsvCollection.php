<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductCsvCollection
{
  protected $iterator;

  protected $pageSize;

  /** @var  BProductCsvColumn[] */
  protected $map;

  /**
   * BProductCsvDataProvider constructor.
   *
   * @param $dataProvider
   */
  public function __construct(CDataProvider $dataProvider, array $map, $pageSize = 700)
  {
    $this->iterator = new CDataProviderIterator($dataProvider, $pageSize);
    foreach($map as $column)
      $this->map[] = new BProductCsvColumn($column['header'], $column['index'], $column['property']);
  }

  public function getHeader()
  {
    $row = [];
    foreach($this->map as $column)
      $row[$column->getIndex()] = $column->getHeader();
    return $row;
  }

  public function getRows()
  {
    foreach($this->iterator as $product)
      yield $this->getCsvRow($product);
  }

  public function getCsvRow($product)
  {
    $row = [];
    foreach($this->map as $column)
      $row[$column->getIndex()] = $column->getValue($product);
    return $row;
  }
}