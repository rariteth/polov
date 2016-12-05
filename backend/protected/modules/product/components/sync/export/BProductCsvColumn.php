<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductCsvColumn
{
  /** @var  string Заголовок столбца */
  protected $header;

  /** @var  integer Порядковый номер колонки */
  protected $index;

  /** @var  string Свойство колонки */
  protected $property;

  /**
   * BProductCsvColumn constructor.
   *
   * @param $header
   * @param $index
   * @param $property
   */
  public function __construct($header, $index, $property)
  {
    $this->header = (string) $header;
    $this->index = (int) $index;
    $this->property = (string) $property;
  }

  /**
   * @return string
   */
  public function getHeader()
  {
    return $this->header;
  }

  /**
   * @return int
   */
  public function getIndex()
  {
    return $this->index;
  }

  /**
   * @return string
   */
  public function getProperty()
  {
    return $this->property;
  }

  public function getValue($object)
  {
    $value = Arr::getValue($object, $this->getProperty());
    return $value;
  }
}