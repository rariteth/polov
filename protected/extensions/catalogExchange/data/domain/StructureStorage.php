<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data\domain;

use argilla\ext\catalogExchange\repository\StructureRepository;
use argilla\ext\catalogExchange\repository\StructureTreeRepository;

class StructureStorage
{
  private $storage;

  private $storageTree;

  private $map;

  public function __construct()
  {
    $this->map = [
      'category' => 'country',
      'collection' => 'category'
    ];

    $this->fillStorage();
  }

  public function getNewStructure(array $structure)
  {
    $onlyNew = [];
    $newTree = [];

    foreach($structure as $element)
    {
      $structureIndex = $this->getClass($element);
      $elementIndex = $this->createElementIndex($structureIndex, $structure);

      if( !isset($this->storage[$structureIndex][$elementIndex]) )
      {
        $this->storage[$structureIndex][$elementIndex] = $element;
        $onlyNew[] = $element;
      }
    }

    return $onlyNew;
  }

  public function set()
  {

  }

  public function getNewStructureTree(array $structure)
  {
    $onlyNew = [];

    foreach($structure as $element)
    {
      $structureIndex = $this->getClass($element);
      if( !($tree = $this->createTree($structureIndex, $structure)) )
        continue;

      $elementIndex = $this->createElementIndex($structureIndex, $structure);
      $treeIndex = $this->createTreeIndex($tree);

      if( !isset($this->storageTree[$treeIndex][$elementIndex]) )
      {
        $this->storageTree[$treeIndex][$elementIndex] = $tree;
        $onlyNew[] = $tree;
      }
    }

    return $onlyNew;
  }

  private function createElementIndex($mapKey, $structure)
  {
    if( !isset($this->map[$mapKey]) )
      return $structure[$mapKey]->name;

    return $this->createElementIndex($this->map[$mapKey], $structure).'/'.$structure[$mapKey]->name;
  }

  private function createTree($mapKey, $structure)
  {
    if( !isset($this->map[$mapKey]) )
      return null;

    return [
      'source' => &$structure[$mapKey],
      'destination' => &$structure[$this->map[$mapKey]]
    ];
  }

  private function createTreeIndex($tree)
  {
    return $this->getClass($tree['source']).'/'.$this->getClass($tree['destination']);
  }

  private function getClass($class)
  {
    $class = explode('\\', get_class($class));
    return strtolower(end($class));
  }

  private function fillStorage()
  {
    $structureRepository = new StructureRepository();
    $structureTreeRepository = new StructureTreeRepository();

    $structureElements = [
      'category',
      'country',
      'collection',
      'partition'
    ];

    $data = [];
    foreach($structureElements as $element)
    {
      $data[$element] = $structureRepository->getStructureAll($element);
    }

    $treeData = $structureTreeRepository->getTreeData();

    foreach($treeData as $treeDatum)
    {
      $treeDatum = [];
    }

    $e = 4;
  }
}