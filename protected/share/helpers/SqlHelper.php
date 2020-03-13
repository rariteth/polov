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
    $criteria->addCondition(self::createFastInCondition($field, $idList, $fieldType));
  }

  public static function createFastInCondition($field, array $idList, $fieldType, $not = false)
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

    $notCondition = $not ? ' NOT' : '';

    return !empty($idList) ? $field.$notCondition.' IN ('.implode(', ', $idList).')' : 'false';
  }

  public static function getCacheKeyByCriteria(CDbCriteria $criteria, $withoutSorting = false)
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

    if( $withoutSorting )
      unset($data['order']);

    return serialize($data);
  }

  public static function insertTablePrefix($table)
  {
    return Yii::app()->db->tablePrefix.trim($table, '{}');
  }

  /**
   * @throws CDbException
   */
  public static function foreignKeyCheckDisable()
  {
    Yii::app()->db->getSchema()->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
  }

  /**
   * @throws CDbException
   */
  public static function foreignKeyCheckEnable()
  {
    Yii::app()->db->getSchema()->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }

}