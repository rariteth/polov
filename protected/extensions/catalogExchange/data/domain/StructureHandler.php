<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\data\domain;

use argilla\catalog\dto\Category;
use argilla\catalog\dto\Collection;
use argilla\catalog\dto\Country;
use argilla\catalog\dto\Partition;
use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\repository\StructureRepository;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\action\WriterAction;
use argilla\ext\catalogExchange\writer\domain\StructureTreeWriter;
use argilla\ext\catalogExchange\writer\domain\StructureWriter;
use argilla\ext\reader\Bundle;

class StructureHandler implements IHandler
{
  private $validator;

  private $repository;

  /**
   * @var StructureStorage
   */
  private $storage;

  public function __construct()
  {
    $this->validator = new DataValidator();
    $this->repository = new StructureRepository();
    $this->storage = new StructureStorage();

    //$structureMap = new Node();
    //$structureMap->addChild(new Node(Country::class));

    /*    $structureMap = new StructureMap();
        $structureMap->createElement(Country::class)
          ->createChild(Category::class)
          ->createChild(Collection::class);

        $structureMap->createElement(Partition::class)
          ->createChild(Collection::class);*/

    /*    $treeMap = [
          ['category' => 'country'],
          ['collection' => 'category'],
          ['partition' => 'collection']
        ];
    */
/*    $structureElements = [
      'category',
      'country',
      'collection',
      'partition'
    ];*/

  }

  public function handleBundle(Bundle $bundle)
  {
    $items = $bundle->getItems();

    $actions = [];
    foreach($items as $item)
    {
      $structure = $this->createStructure($item);
      $this->setStructureWriterActions($actions, $structure);
      $this->setTreeWriterActions($actions, $structure);
    }

    $this->sortActions($actions);

    return $actions;
  }

  private function sortActions(&$actions)
  {
    uasort($actions, function (IWriteAction $a, IWriteAction $b){
      if( $a->getDataType() == StructureWriter::DATA_TYPE && $b->getDataType() == StructureTreeWriter::DATA_TYPE )
        return -1;
      else if ($b->getDataType() == StructureWriter::DATA_TYPE && $a->getDataType() == StructureTreeWriter::DATA_TYPE )
        return 1;

      return 0;
    });
  }

  private function setStructureWriterActions(&$actions, $structure)
  {
    //createStructureActions
    //createAssignmentsTreeAction
    //createAssignmentsAction
    // проверка данных в storage
    // eсли нет добавить

    $onlyNewStructure = $this->storage->getNewStructure($structure);
    $insertStructureAction = new WriterAction(WriterAction::TYPE_INSERT, StructureWriter::DATA_TYPE);
    foreach($onlyNewStructure as $element)
    {
      $insertStructureAction->addItem($element);
    }

    if( !$insertStructureAction->isEmpty() )
      $actions[] = $insertStructureAction;
  }

  private function setTreeWriterActions(&$actions, $structure)
  {
    $newTree = $this->storage->getNewStructureTree($structure);

    $insertTreeAction = new WriterAction(WriterAction::TYPE_INSERT, StructureTreeWriter::DATA_TYPE);
    foreach($newTree as $element)
    {
      $insertTreeAction->addItem($element);
    }

    if( !$insertTreeAction->isEmpty() )
      $actions[] = $insertTreeAction;
  }

  private function createStructure($item)
  {
    list($countryName, $categoryName, $collectionName) = $this->validator->sliceValues($item[0], '/');

    //$productSyncId = $this->validator->clear($item[0]);

    $structure = [];

    if( $countryName )
    {
      $country = new Country();
      $country->name = $this->validator->clear($countryName);
      $structure['country'] = $country;
    }

    if( $categoryName )
    {
      $category = new Category();
      $category->name = $this->validator->clear($categoryName);
      $structure['category'] = $category;
    }

    if( $collectionName )
    {
      $collection = new Collection();
      $collection->name = $this->validator->clear($collectionName);
      $structure['collection'] = $collection;
    }

    return $structure;
  }
}