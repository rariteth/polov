<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\handler\storage;

use argilla\catalog\dto\Structure;
use argilla\ext\catalogExchange\data\UrlMap;
use argilla\ext\catalogExchange\repository\StructureRepository;
use argilla\ext\catalogExchange\repository\StructureTreeRepository;

class StructureStorage
{
  private $storage;

  private $storageTree;

  private $map;

  private $mapTree;

  /**
   * @var UrlMap[]
   */
  private $urlMaps;

  public function __construct()
  {
    $this->map = [
      'category',
      'country',
      'collection',
      'partition',
    ];

    $this->mapTree = [
      'category' => 'country',
      'collection' => 'category',
    ];

    $this->fillStorage();
  }

  /**
   * @param $structureData
   *
   * @return Structure[]
   */
  public function getStructure($structureData)
  {
    $filteredStructureData = array_filter($structureData, function ($datum){
      return !empty($datum);
    });

    $structure = [];

    foreach($filteredStructureData as $structureIndex => $datum)
    {
      $elementIndex = $this->createElementIndexByArrayNames($structureIndex, $filteredStructureData);

      if( !isset($this->storage[$structureIndex][$elementIndex]) )
      {
        $class = 'argilla\catalog\dto\\'.ucfirst($structureIndex);
        $element = new $class;
        $element->name = $datum;

        $structure[$structureIndex] = $element;
      }
      else
      {
        $structure[$structureIndex] = $this->storage[$structureIndex][$elementIndex];
      }
    }

    return $structure;
  }

  /**
   * @param Structure[] $structure
   *
   * @return array
   */
  public function getNewStructure(array $structure)
  {
    $onlyNew = [];

    foreach($structure as $element)
    {
      $structureIndex = $this->getClass($element);
      $elementIndex = $this->createElementIndex($structureIndex, $structure);

      if( !isset($this->storage[$structureIndex][$elementIndex]) )
      {
        $this->storage[$structureIndex][$elementIndex] = $element;
        if( empty($element->url) )
        {
          $element->url = $this->urlMaps[$structureIndex]->generateUrlByName($element->name);
        }
        $onlyNew[] = $element;
      }
    }

    return $onlyNew;
  }

  /**
   * @param Structure[] $structure
   *
   * @return array
   */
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

  private function createElementIndexByArrayNames($mapKey, $structureData)
  {
    if( !isset($this->mapTree[$mapKey]) )
      return $structureData[$mapKey];

    return $this->createElementIndexByArrayNames($this->mapTree[$mapKey], $structureData).'/'.$structureData[$mapKey];
  }

  private function createElementIndex($mapKey, $structure)
  {
    if( !isset($this->mapTree[$mapKey]) )
      return $structure[$mapKey]->name;

    return $this->createElementIndex($this->mapTree[$mapKey], $structure).'/'.$structure[$mapKey]->name;
  }

  private function createTree($mapKey, $structure)
  {
    if( !isset($this->mapTree[$mapKey]) )
      return null;

    return [
      'source' => $structure[$mapKey],
      'destination' => $structure[$this->mapTree[$mapKey]]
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

    $data = [];
    foreach($this->map as $element)
    {
      $data[$element] = $structureRepository->getStructureAll($element);
      $this->urlMaps[$element] = new UrlMap();
      $this->urlMaps[$element]->buildUrlMap($data[$element]);
    }

    foreach($this->map as $element)
    {
      if( isset($this->mapTree[$element]) )
        continue;

      foreach($data[$element] as $structure)
      {
        $this->getNewStructure([$element => $structure]);
      }
    }

    $tree = [];
    foreach($structureTreeRepository->getTreeData() as $treeDatum)
    {
      $source = $treeDatum['src'];
      $sourceId = $treeDatum['src_id'];
      $destination = $treeDatum['dst'];
      $destinationId = $treeDatum['dst_id'];

      $tree[$source][$sourceId] = [
        'source' => $data[$source][$sourceId],
        'destination' => $data[$destination][$destinationId]
      ];
    }

    $structureList = [];
    foreach($tree as $source => $sourceIdList)
    {
      foreach($sourceIdList as $sourceId => $node)
      {
        $structure = [];
        $this->setStructure($structure, $tree, $node);
        $structureList[] = $structure;
        $this->getNewStructure($structure);
        $this->getNewStructureTree($structure);
      }
    }
  }

  private function setStructure(&$structure, $tree, $node)
  {
    $structure[$this->getClass($node['source'])] = $node['source'];
    $structure[$this->getClass($node['destination'])] = $node['destination'];

    if( isset($tree[$this->getClass($node['destination'])][$node['destination']->id]) )
    {
      $newNode = $tree[$this->getClass($node['destination'])][$node['destination']->id];
      $this->setStructure($structure, $tree, $newNode);
    }
  }
}