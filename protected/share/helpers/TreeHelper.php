<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TreeHelper
{
  private static $depth = 0;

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
      $chain = CMap::mergeArray($chain, self::getChain($treeArray, $parent, $parentAttribute, $idAttribute ));
      self::$depth--;
    }

    if( self::$depth == 0 )
      $chain = array_reverse($chain);

    return $chain;
  }
}