<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class StructureIndexCreator
{
  protected $structureIndexPrefix = array(
    'partition' => 'partition',
    'section' => 'section',
    'type' => 'type',
    'category' => 'category',
    'collection' => 'collection'
  );
  
  public function create($elementType, $index, $parentId = null)
  {
    if( !($prefix = Arr::get($this->structureIndexPrefix, $elementType)) )
      throw new RuntimeException('Структурный элемент '.$elementType.' не найден');
    
    return ($parentId ? $parentId : '').$prefix.$index;
  }
}