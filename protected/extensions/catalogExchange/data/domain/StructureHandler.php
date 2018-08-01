<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\data\domain;

use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\repository\StructureRepository;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\actionScope\ActionScope;
use argilla\ext\catalogExchange\writer\domain\AssignmentWriterAction;
use argilla\ext\catalogExchange\writer\domain\StructureTreeWriterAction;
use argilla\ext\catalogExchange\writer\domain\StructureWriterAction;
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
  }

  public function handleBundle(Bundle $bundle)
  {
    $items = $bundle->getItems();

    $actions = [];

    $insertAssignmentAction = new ActionScope(ActionScope::TYPE_INSERT, AssignmentWriterAction::class);
    foreach($items as $item)
    {
      $structure = $this->createStructure($item);

      $this->setStructureWriterActions($actions, $structure);
      $this->setTreeWriterActions($actions, $structure);
      $insertAssignmentAction->addItem($this->createAssignmentBungle($structure, $item));
    }
    if( !$insertAssignmentAction->isEmpty() )
      $actions[] = $insertAssignmentAction;

    $this->sortActions($actions);

    return $actions;
  }

  private function sortActions(&$actions)
  {
    uasort($actions, function (IActionScope $a, IActionScope $b) {
      if( $a->getActionClass() == StructureWriterAction::class && $b->getActionClass() == StructureTreeWriterAction::class )
        return -1;
      else if( $b->getActionClass() == StructureWriterAction::class && $a->getActionClass() == StructureTreeWriterAction::class )
        return 1;

      return 0;
    });
  }

  private function setStructureWriterActions(&$actions, $structure)
  {
    $onlyNewStructure = $this->storage->getNewStructure($structure);
    $insertStructureAction = new ActionScope(ActionScope::TYPE_INSERT, StructureWriterAction::class);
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

    $insertTreeAction = new ActionScope(ActionScope::TYPE_INSERT, StructureTreeWriterAction::class);
    foreach($newTree as $element)
    {
      $insertTreeAction->addItem($element);
    }

    if( !$insertTreeAction->isEmpty() )
      $actions[] = $insertTreeAction;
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

    $structure['collection']->syncId = $item[0];
    foreach($structure as $element)
    {
      $element->visible = 1;
    }

    return $structure;
  }
}