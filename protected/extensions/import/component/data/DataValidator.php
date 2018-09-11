<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\component\data;

class DataValidator
{
  public function clear($value)
  {
    return trim($value);
  }

  public function sliceValues($value, $valueDelimiter)
  {
    if( is_array($value) )
      return $value;

    if( !empty($valueDelimiter) )
    {
      $values = explode($valueDelimiter, $this->clear($value));
      foreach($values as $key => $valueItem)
        $values[$key] = $this->clear($valueItem);

      return $values;
    }

    return [$value];
  }

  public function price($value)
  {
    return $this->float($value);
  }

  public function int($value)
  {
    return (int) $this->clear($value);
  }

  public function float($value)
  {
    return floatval(preg_replace('/[^0-9.]/', '', str_replace(',', '.', $value)));
  }

  public function prepareCollectionSyncId($value)
  {
    return mb_strtolower($this->clear($value));
  }
}