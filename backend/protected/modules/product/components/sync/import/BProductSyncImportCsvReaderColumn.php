<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductSyncImportCsvReaderColumn
{
  private $index;

  private $property;

  private $callback;

  /**
   * BProductSyncImportCsvColumn constructor.
   *
   * @param $index
   * @param $property
   * @param $callback
   */
  public function __construct($index, $property, $callback = null)
  {
    $this->index = $index;
    $this->property = $property;
    $this->callback = $callback;
  }

  public function getValue(array $row)
  {
    $value = isset($row[$this->index]) ? $row[$this->index] : null;

    if(empty($this->callback))
      return $value;

    if( is_array($this->callback))
    {
      foreach( $this->callback as $callback )
        $value = call_user_func($callback, $value);
      return $value;
    }

    return call_user_func($this->callback, $value);
  }

  public function getProperty()
  {
    return $this->property;
  }

  public function getIndex()
  {
    return $this->index;
  }
}