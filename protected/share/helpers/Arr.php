<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.share.helpers
 */
class Arr
{
  const MERGE_INDEX_TYPE = 'merge';

  const REPLACE_INDEX_TYPE = 'replace';

  const ALWAYS_ARRAY_INDEX_TYPE = 'always_array';

  private static $depth = 0;

  /**
   * @param mixed $array
   * @param mixed $key
   * @param mixed $default
   * @param mixed $strict_default_check
   *
   * @return mixed
   */
  public static function get($array, $key, $default = null, $strict_default_check = false)
  {
    if( $strict_default_check )
    {
      return !empty($array[$key]) ? $array[$key] : $default;
    }
    else
    {
      return isset($array[$key]) ? $array[$key] : $default;
    }
  }

  /**
   * Вырезает ключ из массива
   * @static
   *
   * @param      $array
   * @param      $key
   * @param null $default
   * @param bool $strict_default_check
   *
   * @return null
   */
  public static function cut(&$array, $key, $default = null, $strict_default_check = false)
  {
    if( $strict_default_check )
    {
      $value = !empty($array[$key]) ? $array[$key] : $default;
    }
    else
    {
      $value = isset($array[$key]) ? $array[$key] : $default;
    }

    if( isset($array[$key]) )
      unset($array[$key]);

    return $value;
  }

  /**
   * Retrieves multiple keys from an array. If the key does not exist in the
   * array, the default value will be added instead.
   * Get the values "username", "password" from $_POST
   * $auth  = Arr::extract($_POST, array('username', 'password'));
   * $param = Arr::extract($_POST, $param);
   *
   * @param array array to extract keys from
   * @param mixed key or list of key names
   * @param mixed default value
   *
   * @return  mixed
   */
  public static function extract($array, $keys, $default = null)
  {
    $found = array();

    if( is_array($keys) )
    {
      foreach($keys as $key)
      {
        $found[$key] = isset($array[$key]) ? $array[$key] : $default;
      }
    }
    else
    {
      $found = isset($array[$keys]) ? $array[$keys] : $default;
    }

    return $found;
  }

  /**
   * Возвращает первый элемент массива
   *
   * @param mixed $array
   *
   * @return mixed $first_value
   */
  public static function reset(array $array)
  {
    $item = reset($array);

    return $item;
  }

  /**
   * Возвращает последний элемент массива
   *
   * @param mixed $array
   *
   * @return mixed $last_value
   */
  public static function end(array $array)
  {
    $item = end($array);

    return $item;
  }

  /**
   * Проверка массива на наличие ключей
   *
   * @param array $search
   * @param mixed $keys
   *
   * @return bool
   */
  public static function keysExists(array $search, $keys)
  {
    $result = true;

    if( is_array($keys) )
    {
      foreach($keys as $value)
      {
        if( !array_key_exists($value, $search) )
        {
          return false;
        }
      }
    }
    else
    {
      $result = array_key_exists($keys, $search);
    }

    return $result;
  }

  /**
   * Преобразует объект данных в ассоциативный массив
   *
   * @param $obj
   *
   * @return array
   */
  public static function fromObj($obj)
  {
    if( is_object($obj) )
    {
      return get_object_vars($obj);
    }
    else if( is_array($obj) )
    {
      foreach($obj as $key => $value)
      {
        $obj[$key] = call_user_func(__METHOD__, $value);
      }

      return $obj;
    }
    else
    {
      return $obj;
    }
  }

  /**
   * Проверим, пересекаются ли два массива
   *
   * @param mixed $arr1
   * @param mixed $arr2
   *
   * @return mixed
   */
  public static function isIntersec(array $arr1 = array(), array $arr2 = array())
  {
    $intersec = array_intersect($arr1, $arr2);

    return !empty($intersec);
  }

  /**
   * Выполняет trim над всеми элементами массива
   *
   * @param array $array
   * @param string $charlist
   *
   * @return array $array
   */
  public static function trim($array, $charlist = '')
  {
    if( is_array($array) )
    {
      foreach($array as $key => $value)
      {
        if( !empty($charlist) )
        {
          $array[$key] = self::trim($value, $charlist);
        }
        else
        {
          $array[$key] = self::trim($value);
        }
      }
    }
    elseif( is_string($array) )
    {
      if( !empty($charlist) )
      {
        $array = trim($array, $charlist);
      }
      else
      {
        $array = trim($array);
      }
    }

    return $array;
  }

  /**
   * @static
   *
   * @param $glue
   * @param array $array
   *
   * @return mixed
   */
  public static function implode(array $array, $glue)
  {
    foreach($array as $key => $value)
    {
      if( empty($value) )
      {
        unset($array[$key]);
      }
    }

    return preg_replace("/\s+/", " ", implode($glue, $array));
  }

  public static function reflect($array)
  {
    return array_combine($array, $array);
  }

  /**
   * @param mixed $data
   *
   * @return mixed
   */
  public static function reduce($data)
  {
    if( is_array($data) )
    {
      return self::reset($data);
    }
    else
    {
      return $data;
    }
  }

  /**
   * Объединение ассоциативных массивов.
   * В отличие от CMap::mergeArray перекрывает целочисленные ключи, а не увеличивает индекс элементов
   *
   * @param array $a
   * @param array $b
   *
   * @return array
   */
  public static function mergeAssoc(array $a, array $b = null)
  {
    $args = func_get_args();
    $res = array_shift($args);

    while(!empty($args))
    {
      $next = array_shift($args);
      foreach($next as $k => $v)
      {
        if( is_array($v) && isset($res[$k]) && is_array($res[$k]) )
          $res[$k] = self::mergeAssoc($res[$k], $v);
        else
          $res[$k] = $v;
      }
    }

    return $res;
  }

  /**
   * Объединяет массив по колонкам. Без повтореня строк
   * @param array $data
   *
   * @return array
   */
  public static function mergeByColumn(array $data)
  {
    $merged = array();

    foreach(self::reset($data) as $columnIndex => $cell)
    {
      foreach($data as $rowIndex => $row)
      {
        if( !isset($merged[$columnIndex]) )
        {
          $merged[$columnIndex][$rowIndex] = $data[$rowIndex][$columnIndex];
        }
        else
        {
          if( !in_array($data[$rowIndex][$columnIndex], $merged[$columnIndex]) )
          {
            $merged[$columnIndex][$rowIndex] = $data[$rowIndex][$columnIndex];
          }
        }
      }
    }

    foreach($merged as $columnIndex => $coll)
    {
      if( count($coll) == 1 )
      {
        $merged[$columnIndex] = self::reset($coll);
      }
    }

    return $merged;
  }

  /**
   * Объединяет массив по колонкам. Если в строках есть хоть один отличающийся эдемент, колонка не объединяется
   * @param array $data
   *
   * @return array
   */
  public static function mergeByColumnOnlyDifferent(array $data)
  {
    $merged = array();

    foreach(self::reset($data) as $columnIndex => $cell)
    {
      foreach($data as $rowIndex => $row)
      {
        $merged[$columnIndex][$rowIndex] = $data[$rowIndex][$columnIndex];
      }
    }

    foreach($merged as $columnIndex => $coll)
    {
      if( count($coll) == 1 || self::allElementsSame($merged[$columnIndex]) )
      {
        $merged[$columnIndex] = self::reset($coll);
      }
    }

    return $merged;
  }

  /**
   * Обединяет 2 масива, общие илименты склеивает через $elementDelimiter
   * @param array $a
   * @param array $b
   * @param string $elementDelimiter
   *
   * @return array
   */
  public static function mergeElement(array $a, array $b, $elementDelimiter = ' ')
  {
    $result = $a;
    foreach($result as $key => $value)
    {
      if( isset($b[$key]) )
      {
        $result[$key] = implode($elementDelimiter, array($value, $b[$key]));
      }
    }

    foreach($b as $key => $value)
    {
      if( !isset($result[$key]) )
      {
        $result[$key] = $value;
      }
    }

    return $result;
  }

  public static function allElementsSame($array)
  {
    foreach($array as $value)
    {
      if( isset($oldValue) && $oldValue != $value  )
        return false;

      if( !isset($oldValue) )
        $oldValue = $value;
    }

    return true;
  }

  /**
   * Делит массив на $countOfParts колонок
   *
   * @param array $array
   * @param int $countOfParts
   * @param bool $resetIndex - не использовать ассоциативные ключи, по умолчанию true
   * @param bool $flipSort - сортировка элементов по горизонтали, по умолчанию false
   *
   * @return array
   */
  public static function divide(array $array, $countOfParts = 2, $resetIndex = true, $flipSort = false)
  {
    if( !count($array) )
      return array();

    $matrix = self::createMatrix($countOfParts, $array);
    $outArray = self::createArrayByMatrix($array, $matrix, $resetIndex, $flipSort);

    return $outArray;
  }

  /**
   * @param $array
   * @param $itemKey
   * @param $item
   */
  public static function push(&$array, $itemKey, $item)
  {
    if( !isset($array[$itemKey]) )
    {
      $array[$itemKey] = array();
    }

    $array[$itemKey][] = $item;
  }

  /**
   * @param $array
   * @param $after
   * @param $item
   * @param $itemKey
   */
  public static function insertAfter(&$array, $itemKey, $item, $after)
  {
    $counter = 1;
    foreach($array as $key => $value)
    {
      if( $key === $after )
      {
        break;
      }

      $counter++;
    }

    $array_head = array_slice($array, 0, $counter, true);
    $array_tail = array_slice($array, $counter, null, true);
    $array = self::mergeAssoc($array_head, array($itemKey => $item));
    $array = self::mergeAssoc($array, $array_tail);
  }

  /**
   * @param $array - массив элементы которого нужно отфильтровать
   * @param string|array $keys - ключ или массив ключей элементов $array которые нужно сравнить с $value
   * @param $value
   * @param $condition - OR или AND условие сравнения нескольких ключей
   *
   * @return array
   */
  public static function filter($array, $keys, $value, $condition = 'OR')
  {
    $keys = !is_array($keys) ? array($keys) : $keys;
    $condition = strtolower($condition);

    return array_filter($array, function ($element) use ($keys, $value, $condition)
    {
      foreach($keys as $key)
      {
        if( !isset($element[$key]) )
          continue;

        $result = $element[$key] === $value ? true : false;

        if( $condition == 'or' && $result )
          return true;

        if( $condition == 'and' && !$result )
          return false;
      }

      return false;
    });
  }

  /**
   * @param array $array
   *
   * @return array
   */
  public static function flatten(array $array)
  {
    $result = array();
    array_walk_recursive($array, function ($value, $key) use (&$result)
    {
      $result[$key] = $value;
    });

    return $result;
  }

  /**
   * Следующий после $current элемент массива
   *
   * @param $array
   * @param $current
   * @param bool $cycle - по кругу
   *
   * @return mixed|null
   */
  public static function next($array, $current, $cycle = false)
  {
    if( empty($array) || count($array) == 1 )
      return null;

    $element = reset($array);

    while($element)
    {
      if( Utils::compareObjects($element, $current) )
      {
        $next = next($array);

        return $cycle && !$next ? reset($array) : $next;
      }

      $element = next($array);
    }

    return null;
  }

  /**
   * Предыдущий перед $current элемент массива
   *
   * @param $array
   * @param $current
   * @param bool $cycle - по кругу
   *
   * @return mixed|null
   */
  public static function prev($array, $current, $cycle = false)
  {
    $revers = array_reverse($array);

    return self::next($revers, $current, $cycle);
  }

  /**
   * Возвращает случайный элемент из массива $elements
   *
   * @param array $elements
   *
   * @return mixed
   */
  public static function random(array $elements)
  {
    shuffle($elements);

    return current($elements);
  }

  /**
   * Возвращает массив сгрупированный по $attribute
   *
   * @param $array
   * @param $attribute
   * @param string $indexType (Arr::MERGE_INDEX_TYPE или Arr::REPLACE_INDEX_TYPE или Arr::ALWAYS_ARRAY_INDEX_TYPE )
   *
   * @return array
   * @throws Exception
   */
  public static function indexBy($array, $attribute, $indexType = self::MERGE_INDEX_TYPE)
  {
    if( !in_array($indexType, array(self::MERGE_INDEX_TYPE, self::REPLACE_INDEX_TYPE, self::ALWAYS_ARRAY_INDEX_TYPE)) )
      throw new Exception("Не верный indexType = ".$indexType);

    if( is_null($attribute) )
      return $array;

    $indexedData = array();
    foreach($array as $data)
    {
      $attrValue = is_array($data) ? $data[$attribute] : $data->{$attribute};

      switch($indexType)
      {
        case self::MERGE_INDEX_TYPE:
          if( !isset($indexedData[$attrValue]) )
          {
            $indexedData[$attrValue] = $data;
          }
          else if( !self::isNested($indexedData[$attrValue]) )
          {
            $indexedData[$attrValue] = array($indexedData[$attrValue]);
            $indexedData[$attrValue][] = $data;
          }
          else
          {
            $indexedData[$attrValue][] = $data;
          }
          break;

        case self::REPLACE_INDEX_TYPE:
          $indexedData[$attrValue] = $data;
          break;

        case self::ALWAYS_ARRAY_INDEX_TYPE:
          $indexedData[$attrValue][] = $data;
          break;
      }
    }

    return $indexedData;
  }

  /**
   * Содержет сложенные массив
   *
   * @param $array
   *
   * @return bool
   */
  public static function isNested($array)
  {
    if( !is_array($array) )
      return false;

    return is_array(self::reset($array));
  }

  /**
   * Из древовидного массива строит последовательность
   *
   * @param $treeArray
   * @param $key
   * @param string $parentAttribute
   * @param string $idAttribute
   *
   * @return array|null
   */
  public static function getChain(&$treeArray, $key, $parentAttribute = 'parent', $idAttribute = 'id')
  {
    if( !isset($treeArray[$key]) )
    {
      return null;
    }

    $element = $treeArray[$key];

    $id = $element[$idAttribute];
    $parent = $element[$parentAttribute];

    $chain = array();
    $chain[$id] = $element;

    if( !empty($parent) )
    {
      self::$depth++;
      $chain = CMap::mergeArray($chain, self::getChain($treeArray, $parent, $parentAttribute, $idAttribute));
      self::$depth--;
    }

    if( self::$depth == 0 )
      $chain = array_reverse($chain);

    return $chain;
  }

  /**
   * Добавляет $attributeFromName элимент из массива $from в $to если он существует
   *
   * @param $to
   * @param $from
   * @param $attributeFromName
   * @param $attributeToName
   */
  public static function insertIfExists($from, &$to, $attributeFromName = '', $attributeToName = null)
  {
    if( $value = self::get($from, $attributeFromName) )
      $to[isset($attributeToName) ? $attributeToName : $attributeFromName] = $value;
  }

  /**
   * @param $from
   * @param $to
   * @param $attributesList ('from' => 'to')
   */
  public static function insertIfExistsList($from, &$to, $attributesList)
  {
    foreach($attributesList as $formAttr => $toAttr)
    {
      if( is_numeric($formAttr) )
      {
        $formAttr = $toAttr;
      }
      self::insertIfExists($from, $to, $formAttr, $toAttr);
    }
  }

  public static function uniqueKey($array, $prefix)
  {
    $uniqueKey = $prefix;

    $counter = 1;
    while( isset($array[$uniqueKey]) )
    {
      $uniqueKey = $prefix.$counter++;
    }

    return $uniqueKey;
  }

  /**
   * Извлекает колонки $columns( может быть сторокой) из массива $array
   *
   * @param $array
   * @param string |array $columns
   * @param null $defaultValue
   *
   * @return array
   */
  public static function extractColumns($array, $columns, $defaultValue = null)
  {
    $out = array();

    if( !self::isNested($array) )
      return self::extract($array, $columns, $defaultValue);

    foreach($array as $index => $row)
    {
      $out[$index] = self::extract($row, $columns, $defaultValue);
    }

    return $out;
  }

  public static function getDiff($array)
  {
    $hashList = array();
    $diff = array();
    foreach($array as $arrayKey => $row)
    {
      $hashData = array();
      foreach($row as $cell)
      {
        $hashData[] = $cell;
      }
      $hash = implode('', $hashData);

      if( isset($hashList[$hash]) )
        continue;

      $diff[$arrayKey] = $row;
      $hashList[$hash] = $hash;
    }

    return $diff;
  }

  /**
   * Содает массив с теме же ключами что и значения
   * @param $array
   *
   * @return array
   */
  public static function createWithSameKeys($array)
  {
    return array_combine($array, $array);
  }

  public static function arrayToString($array, $clear = true)
  {
    $string = print_r($array, true);

    if( $clear)
    {
      $string = preg_replace('/\s+/', ' ', $string);
      $string = preg_replace('/\n?Array\s\(\s|\)/', '', $string);
      $string = preg_replace('/\s=>\s\[\d+\]/', '', $string);
      $string = preg_replace('/(\[\w+\])/', "\n\r$1", $string);
      $string = preg_replace('/\ +/', ' ', $string);
    }

    return $string;
  }

  private static function createMatrix($countColumns, $array)
  {
    $matrix = array();
    $countElements = count($array);
    $rowsCount = ceil($countElements / $countColumns);

    for($rowIndex = 0; $rowIndex < $rowsCount; $rowIndex++)
    {
      for($columnIndex = 0; $columnIndex < $countColumns; $columnIndex++)
      {
        $value = array_shift($array) ? 1 : 0;
        $matrix[$columnIndex][$rowIndex] = $value;
      }
    }

    return $matrix;
  }

  private static function createArrayByMatrix($array, $matrix, $resetKeys = true, $flipSort = false)
  {
    if( empty($matrix) || empty($array) )
      return array();

    $countColumns = count($matrix);
    $rowsCount = count($matrix[0]);

    $outArray = array();

    $arrayProcess = function ($columnIndex, $rowIndex) use ($matrix, $resetKeys, &$outArray, &$array)
    {
      if( $matrix[$columnIndex][$rowIndex] == 1 )
      {
        reset($array);
        $key = key($array);
        $value = array_shift($array);
        $outArray[$columnIndex][$resetKeys ? $rowIndex : $key] = $value;
      }
    };

    if( !$flipSort )
    {
      for($columnIndex = 0; $columnIndex < $countColumns; $columnIndex++)
      {
        for($rowIndex = 0; $rowIndex < $rowsCount; $rowIndex++)
        {
          $arrayProcess($columnIndex, $rowIndex);
        }
      }
    }
    else
    {
      for($rowIndex = 0; $rowIndex < $rowsCount; $rowIndex++)
      {
        for($columnIndex = 0; $columnIndex < $countColumns; $columnIndex++)
        {
          $arrayProcess($columnIndex, $rowIndex);
        }
      }
    }

    return $outArray;
  }
}