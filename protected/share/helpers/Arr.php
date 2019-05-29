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
          if( isset($data[$rowIndex][$columnIndex]) )
          {
            if( !in_array($data[$rowIndex][$columnIndex], $merged[$columnIndex]) )
            {
              $merged[$columnIndex][$rowIndex] = $data[$rowIndex][$columnIndex];
            }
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
   * Обединяет 2 масива, общие элементы склеивает через $elementDelimiter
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
        $result[$key] = implode($elementDelimiter, [$value, $b[$key]]);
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

  /**
   * Объединаяет все вложенные моссива втогого уровня
   * Пример:
   *  из массива
   *   [
   *     ['val1', 'val2'],
   *     ['val3'],
   *   ]
   *  сделает
   *  [
   *    'val1',
   *    'val2',
   *    'val3'
   *  ]
   *
   * @param array $array
   *
   * @return mixed
   */
  public static function mergeLevel2(array $array)
  {
    return call_user_func_array('array_merge', $array);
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
      $values = array_values($elements);
      $k = rand(0, count($values) - 1);
      return $values[$k];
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

  /**
   * Retrieves the value of an array element or object property with the given key or property name.
   * If the key does not exist in the array or object, the default value will be returned instead.
   *
   * The key may be specified in a dot format to retrieve the value of a sub-array or the property
   * of an embedded object. In particular, if the key is `x.y.z`, then the returned value would
   * be `$array['x']['y']['z']` or `$array->x->y->z` (if `$array` is an object). If `$array['x']`
   * or `$array->x` is neither an array nor an object, the default value will be returned.
   * Note that if the array already has an element `x.y.z`, then its value will be returned
   * instead of going through the sub-arrays. So it is better to be done specifying an array of key names
   * like `['x', 'y', 'z']`.
   *
   * Below are some usage examples,
   *
   * ```php
   * // working with array
   * $username = \yii\helpers\ArrayHelper::getValue($_POST, 'username');
   * // working with object
   * $username = \yii\helpers\ArrayHelper::getValue($user, 'username');
   * // working with anonymous function
   * $fullName = \yii\helpers\ArrayHelper::getValue($user, function ($user, $defaultValue) {
   *     return $user->firstName . ' ' . $user->lastName;
   * });
   * // using dot format to retrieve the property of embedded object
   * $street = \yii\helpers\ArrayHelper::getValue($users, 'address.street');
   * // using an array of keys to retrieve the value
   * $value = \yii\helpers\ArrayHelper::getValue($versions, ['1.0', 'date']);
   * ```
   *
   * @param array|object $array array or object to extract value from
   * @param string|\Closure|array $key key name of the array element, an array of keys or property name of the object,
   * or an anonymous function returning the value. The anonymous function signature should be:
   * `function($array, $defaultValue)`.
   * The possibility to pass an array of keys is available since version 2.0.4.
   * @param mixed $default the default value to be returned if the specified array key does not exist. Not used when
   * getting value from an object.
   * @return mixed the value of the element if found, default value otherwise
   * @throws InvalidParamException if $array is neither an array nor an object.
   */
  public static function getValue($array, $key, $default = null)
  {
    if( $key instanceof \Closure )
    {
      return $key($array, $default);
    }
    if( is_array($key) )
    {
      $lastKey = array_pop($key);
      foreach($key as $keyPart)
      {
        $array = static::getValue($array, $keyPart);
      }
      $key = $lastKey;
    }
    if( is_array($array) && array_key_exists($key, $array) )
    {
      return $array[$key];
    }
    if( ($pos = strrpos($key, '.')) !== false )
    {
      $array = static::getValue($array, substr($key, 0, $pos), $default);
      $key = substr($key, $pos + 1);
    }
    if( is_object($array) )
    {
      // this is expected to fail if the property does not exist, or __get() is not implemented
      // it is not reliably possible to check whether a property is accessable beforehand
      return $array->$key;
    }
    elseif( is_array($array) )
    {
      return array_key_exists($key, $array) ? $array[$key] : $default;
    }
    else
    {
      return $default;
    }
  }

  /**
   * Returns the values of a specified column in an array.
   * The input array should be multidimensional or an array of objects.
   * For example,
   * ```php
   * $array = [
   *     ['id' => '123', 'data' => 'abc'],
   *     ['id' => '345', 'data' => 'def'],
   * ];
   * $result = ArrayHelper::getColumn($array, 'id');
   * // the result is: ['123', '345']
   * // using anonymous function
   * $result = ArrayHelper::getColumn($array, function ($element) {
   *     return $element['id'];
   * });
   * ```
   *
   * @param array $array
   * @param string|\Closure $name
   * @param boolean $keepKeys whether to maintain the array keys. If false, the resulting array
   * will be re-indexed with integers.
   *
   * @return array the list of column values
   */
  public static function getColumn($array, $name, $keepKeys = true)
  {
    $result = [];
    if( $keepKeys )
    {
      foreach($array as $k => $element)
      {
        $result[$k] = static::getValue($element, $name);
      }
    }
    else
    {
      foreach($array as $element)
      {
        $result[] = static::getValue($element, $name);
      }
    }

    return $result;
  }

  /**
   * Indexes and/or groups the array according to a specified key.
   * The input should be either multidimensional array or an array of objects.
   * The $key can be either a key name of the sub-array, a property name of object, or an anonymous
   * function that must return the value that will be used as a key.
   * $groups is an array of keys, that will be used to group the input array into one or more sub-arrays based
   * on keys specified.
   * If the `$key` is specified as `null` or a value of an element corresponding to the key is `null` in addition
   * to `$groups` not specified then the element is discarded.
   * For example:
   * ```php
   * $array = [
   *     ['id' => '123', 'data' => 'abc', 'device' => 'laptop'],
   *     ['id' => '345', 'data' => 'def', 'device' => 'tablet'],
   *     ['id' => '345', 'data' => 'hgi', 'device' => 'smartphone'],
   * ];
   * $result = ArrayHelper::index($array, 'id');
   * ```
   * The result will be an associative array, where the key is the value of `id` attribute
   * ```php
   * [
   *     '123' => ['id' => '123', 'data' => 'abc', 'device' => 'laptop'],
   *     '345' => ['id' => '345', 'data' => 'hgi', 'device' => 'smartphone']
   *     // The second element of an original array is overwritten by the last element because of the same id
   * ]
   * ```
   * An anonymous function can be used in the grouping array as well.
   * ```php
   * $result = ArrayHelper::index($array, function ($element) {
   *     return $element['id'];
   * });
   * ```
   * Passing `id` as a third argument will group `$array` by `id`:
   * ```php
   * $result = ArrayHelper::index($array, null, 'id');
   * ```
   * The result will be a multidimensional array grouped by `id` on the first level, by `device` on the second level
   * and indexed by `data` on the third level:
   * ```php
   * [
   *     '123' => [
   *         ['id' => '123', 'data' => 'abc', 'device' => 'laptop']
   *     ],
   *     '345' => [ // all elements with this index are present in the result array
   *         ['id' => '345', 'data' => 'def', 'device' => 'tablet'],
   *         ['id' => '345', 'data' => 'hgi', 'device' => 'smartphone'],
   *     ]
   * ]
   * ```
   * The anonymous function can be used in the array of grouping keys as well:
   * ```php
   * $result = ArrayHelper::index($array, 'data', [function ($element) {
   *     return $element['id'];
   * }, 'device']);
   * ```
   * The result will be a multidimensional array grouped by `id` on the first level, by the `device` on the second one
   * and indexed by the `data` on the third level:
   * ```php
   * [
   *     '123' => [
   *         'laptop' => [
   *             'abc' => ['id' => '123', 'data' => 'abc', 'device' => 'laptop']
   *         ]
   *     ],
   *     '345' => [
   *         'tablet' => [
   *             'def' => ['id' => '345', 'data' => 'def', 'device' => 'tablet']
   *         ],
   *         'smartphone' => [
   *             'hgi' => ['id' => '345', 'data' => 'hgi', 'device' => 'smartphone']
   *         ]
   *     ]
   * ]
   * ```
   *
   * @param array $array the array that needs to be indexed or grouped
   * @param string|\Closure|null $key the column name or anonymous function which result will be used to index the array
   * @param string|string[]|\Closure[]|null $groups the array of keys, that will be used to group the input array
   * by one or more keys. If the $key attribute or its value for the particular element is null and $groups is not
   * defined, the array element will be discarded. Otherwise, if $groups is specified, array element will be added
   * to the result array without any key. This parameter is available since version 2.0.8.
   *
   * @return array the indexed and/or grouped array
   */
  public static function index($array, $key, $groups = [])
  {
    $result = [];
    $groups = (array)$groups;
    foreach($array as $element)
    {
      $lastArray = &$result;
      foreach($groups as $group)
      {
        $value = static::getValue($element, $group);
        if( !array_key_exists($value, $lastArray) )
        {
          $lastArray[$value] = [];
        }
        $lastArray = &$lastArray[$value];
      }
      if( $key === null )
      {
        if( !empty($groups) )
        {
          $lastArray[] = $element;
        }
      }
      else
      {
        $value = static::getValue($element, $key);
        if( $value !== null )
        {
          $lastArray[$value] = $element;
        }
      }
      unset($lastArray);
    }

    return $result;
  }

  /**
   * Builds a map (key-value pairs) from a multidimensional array or an array of objects.
   * The `$from` and `$to` parameters specify the key names or property names to set up the map.
   * Optionally, one can further group the map according to a grouping field `$group`.
   * For example,
   * ```php
   * $array = [
   *     ['id' => '123', 'name' => 'aaa', 'class' => 'x'],
   *     ['id' => '124', 'name' => 'bbb', 'class' => 'x'],
   *     ['id' => '345', 'name' => 'ccc', 'class' => 'y'],
   * ];
   * $result = ArrayHelper::map($array, 'id', 'name');
   * // the result is:
   * // [
   * //     '123' => 'aaa',
   * //     '124' => 'bbb',
   * //     '345' => 'ccc',
   * // ]
   * $result = ArrayHelper::map($array, 'id', 'name', 'class');
   * // the result is:
   * // [
   * //     'x' => [
   * //         '123' => 'aaa',
   * //         '124' => 'bbb',
   * //     ],
   * //     'y' => [
   * //         '345' => 'ccc',
   * //     ],
   * // ]
   * ```
   *
   * @param array $array
   * @param string|\Closure $from
   * @param string|\Closure $to
   * @param string|\Closure $group
   *
   * @return array
   */
  public static function map($array, $from, $to, $group = null)
  {
    $result = [];
    foreach($array as $element)
    {
      $key = static::getValue($element, $from);
      $value = static::getValue($element, $to);
      if( $group !== null )
      {
        $result[static::getValue($element, $group)][$key] = $value;
      }
      else
      {
        $result[$key] = $value;
      }
    }

    return $result;
  }

  /**
   * Ищет в массиве $array экземпляр класса $class
   *
   * @param array $array
   * @param string $class
   *
   * @return mixed
   */
  public static function findClass($array, $class)
  {
    foreach($array as $element)
    {
      if( $element instanceof $class )
        return $element;
    }

    return null;
  }

  public static function convertRangeToFilterLabels($elasticRange)
  {
    $ranges = [];

    foreach($elasticRange as $item)
    {
      $item['to'] = intval($item['to']);
      $item['from'] = intval($item['from']);
      if( empty($item['from']) )
      {
        $ranges[] = [$item['from'], ($item['to'] - 1)];
      }
      else if( empty($item['to']) )
      {
        $ranges[] = [$item['from'], 9999999];
      }
      else
      {
        $ranges[] = [$item['from'], ($item['to'] - 1)];
      }
    }

    return $ranges;
  }
  
  public static function uasort($data = [], $field)
  {
    uasort($data, function ($a, $b) use($field) {
      return strcmp($a->{$field}, $b->{$field});
    });
  
    return $data;
  }
  
}