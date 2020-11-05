<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\merlion\components\import\product\components;

use argilla\import\product\command\StructureFactory;
use argilla\import\component\data\DataValidator;
use argilla\import\component\IHandler;
use argilla\import\product\handler\storage\StructureStorage;
use argilla\import\product\repository\StructureRepository;
use argilla\core\reader\Bundle;
use Arr;
use ArrayIterator;

class StructureCommandGenerator implements IHandler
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

      $assignmentBundleList[] = $this->createAssignmentBundle($structure, $item);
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

  private function createAssignmentBundle($structure, $item)
  {
    $syncId = $this->validator->clear($item['syncId']);

    $bundle = new Bundle();
    $bundle->setPropertyValue('syncId', $syncId);
    $bundle->setItems($structure);

    return $bundle;
  }

  private function createStructure($item)
  {
    $structure = $this->storage->getStructure([
      'category' => $this->validator->clear($item['category']),
      'type' => $this->validator->clear($item['type']),
      'section' => $this->validator->clear($item['section']),
      'partition' => $this->validator->clear($item['partition'])
    ]);

    foreach($structure as $element)
    {
      $element->visible = 1;
    }

    return $structure;
  }
}