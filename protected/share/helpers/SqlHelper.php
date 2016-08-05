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
}