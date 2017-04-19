<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SqlHelper
{
  const INT_TYPE = 'int';

  const STRING_TYPE = 'string';

  public static function setFastInCondition(CDbCriteria $criteria, $field, array $idList, $fieldType)
  {
    array_walk($idList, function(&$element) use($fieldType)
    {
      switch($fieldType)
      {
        case self::INT_TYPE:
          $element = intval($element);
        break;

        case self::STRING_TYPE:
          $element = '\''.$element.'\'';
        break;
      }
    });

    $condition = !empty($idList) ? $field.' IN ('.implode(', ', $idList).')' : 'false';
    $criteria->addCondition($condition);
  }

  public static function getCacheKeyByCriteria(CDbCriteria $criteria)
  {
    $data = $criteria->toArray();

    $counter = 0;
    $newKeys = [];
    $replaceArray = [];
    foreach($data['params'] as $key => $value)
    {
      $newKeys[$counter] = $value;
      $replaceArray[$key] = $counter;
      $counter++;
    }
    $data['condition'] = strtr($data['condition'], $replaceArray);
    $data['params'] = $newKeys;

    return serialize($data);
  }

  public static function insertTablePrefix($table)
  {
    return Yii::app()->db->tablePrefix.trim($table, '{}');
  }
}