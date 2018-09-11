<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\product\handler;

use argilla\import\product\command\StructureFactory;
use argilla\import\component\data\DataValidator;
use argilla\import\component\IHandler;
use argilla\import\product\handler\storage\StructureStorage;
use argilla\import\product\repository\StructureRepository;
use argilla\core\reader\Bundle;
use ArrayIterator;

class StructureHandler implements IHandler
{
  /**
   * @var DataValidator
   */
  private $validator;

  /**
   * @var StructureRepository
   */
  private $repository;

  /**
   * @var StructureStorage
   */
  private $storage;

  /**
   * @var StructureFactory
   */
  private $structureFactory;

  public function __construct()
  {
    $this->validator = new DataValidator();
    $this->repository = new StructureRepository();
    $this->storage = new StructureStorage();
    $this->structureFactory = new StructureFactory();
  }

  public function createCommandList(Bundle $bundle)
  {
    $commands = [];

    $assignmentBundleList = [];
    foreach($bundle->getItems() as $item)
    {
      $structure = $this->createStructure($item);
      $commands[] = $this->createInsertStructureCommand($structure);
      $commands[] = $this->createInsertStructureTreeCommand($structure);

      $assignmentBundleList[] = $this->createAssignmentBungle($structure, $item);
    }

    $commands[] = $this->structureFactory->createInsertAssignmentCommand(new ArrayIterator($assignmentBundleList), 30);

    return $commands;
  }

  /**
   * @param $structure
   *
   * @return \argilla\core\command\ICommand
   */
  private function createInsertStructureCommand($structure)
  {
    return $this->structureFactory->createInsertStructureCommand($this->repository, new ArrayIterator($this->storage->getNewStructure($structure)), 10);
  }

  /**
   * @param $structure
   *
   * @return \argilla\core\command\ICommand
   */
  private function createInsertStructureTreeCommand( $structure)
  {
    $newTree = $this->storage->getNewStructureTree($structure);
    return $this->structureFactory->createInsertAssignmentTreeCommand(new ArrayIterator($newTree), 20);
  }

  private function createAssignmentBungle($structure, $item)
  {
    $syncId = $this->validator->clear($item[8]);

    $bundle = new Bundle();
    $bundle->setPropertyValue('syncId', $syncId);
    $bundle->setItems($structure);

    return $bundle;
  }

  private function createStructure($item)
  {
    list($countryName, $categoryName, $collectionName) = $this->validator->sliceValues($item[0], '/');

    $structure = $this->storage->getStructure([
      'country' => $this->validator->clear($countryName),
      'category' => $this->validator->clear($categoryName),
      'collection' => $this->validator->clear($collectionName),
      'partition' => !empty($item[1]) ? $this->validator->clear($item[1]) : 'Обои'
    ]);

    $structure['collection']->syncId = $this->validator->prepareCollectionSyncId($item[0]);
    foreach($structure as $element)
    {
      $element->visible = 1;
    }

    return $structure;
  }
}