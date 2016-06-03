<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentHelper
{
  public static $classPrefix = 'Product';

  /**
   * @param $class
   *
   * @return string
   */
  public static function modelToField($class)
  {
    return lcfirst(str_replace(static::$classPrefix, '', $class)).'_id';
  }

  /**
   * @param $class
   *
   * @return string
   */
  public static function modelToRelation($class)
  {
    return lcfirst(str_replace(static::$classPrefix, '', $class));
  }

  /**
   * @param $row
   *
   * @return string
   */
  public static function fieldToModel($row)
  {
    return static::$classPrefix.ucfirst(str_replace('_id', '', $row));
  }

  public static function tableNameToModel($model)
  {
    return '{{'.Utils::toSnakeCase($model).'}}';
  }

  public static function fieldToRelation($field)
  {
    return str_replace('_id', '', $field);
  }
}