<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductSyncImportCsvReaderRow
{
  /** @var  BProductSyncImportCsvReaderColumn[] */
  private $map;

  /** @var  integer Номер колонки первичного ключа */
  private $pk;

  public function __construct($pk, array $map)
  {
    $this->pk = $pk;

    foreach($map as $column)
      $this->map[] = new BProductSyncImportCsvReaderColumn($column['index'], $column['property']);
  }

  public function parse(array $row, $line = null)
  {
    $row = array_map('trim', $row);

    if(empty($row[$this->pk]))
      return false;

    $attributes = [];
    foreach($this->map as $column)
      $attributes[$column->getProperty()] = $column->getValue($row);

    $attributes = array_filter($attributes, function($attribute) {
      return ($attribute === null || empty($attribute)) && $attribute !== '0' ? false : true;
    });

    return new BProductSyncImportCsvProduct($row[$this->pk], $attributes);
  }
}