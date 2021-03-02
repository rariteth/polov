<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class AssignmentHelper
 * @method static array arrayFieldToType(array $array)
 * @method static array arrayTypeToField(array $array)
 */
class AssignmentHelper
{
  public static $classPrefix = 'Product';

  public static function __callStatic($name, $arguments)
  {
    $methodName = lcfirst(preg_replace('/^array(\w+)$/', '$1', $name));
    if( !method_exists(__CLASS__, $methodName) )
      throw new RuntimeException('Метод '.$name.' не найден в классе');

    return array_map(function ($argument) use ($methodName) {
      return self::{$methodName}($argument);
    }, Arr::get($arguments, 0, []));
  }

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
  public static function modelToType($class)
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

  public static function modelToTableName($model)
  {
    return '{{'.Utils::toSnakeCase($model).'}}';
  }

  public static function fieldToType($field)
  {
    return str_replace('_id', '', $field);
  }

  public static function fieldToTableName($field)
  {
    return self::modelToTableName(self::fieldToModel($field));
  }

  public static function typeToModel($type)
  {
    return static::$classPrefix.ucfirst($type);
  }

  public static function typeToField($type)
  {
    return static::modelToField(static::typeToModel($type));
  }

  public static function createChainsListFromStructureDeclaration($structureDeclaration)
  {
    $chains = [];
    foreach($structureDeclaration as $lastChild => $parent)
    {
      $chain = [];
      self::createChain($parent, $chain, $structureDeclaration);
      if( !self::isInChains($chains, $parent) )
        $chains[$parent] = $chain;
    }

    return $chains;
  }

  protected static function createChain($parent, &$chain, $structureDeclaration)
  {
    foreach($structureDeclaration as $child => $itemParent )
    {
      if($parent == $itemParent)
      {
        $chain[$parent] = $parent;
        self::createChain($child, $chain, $structureDeclaration);
        if(isset($chain[$itemParent]))
          $chain[$child] = $child;
      }
    }
  }

  protected static function isInChains($chains, $parent)
  {
    foreach($chains as $elements)
    {
      if(isset($elements[$parent]))
        return true;
    }

    return false;
  }


}