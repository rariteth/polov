<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\data\domain\ProductIdManager;
use argilla\ext\catalogExchange\repository\AssignmentRepository;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;
use argilla\ext\reader\Bundle;

class AssignmentWriterAction implements IWriterAction
{
  /**
   * @var AssignmentRepository
   */
  private $assignmentRepository;

  public function __construct()
  {
    $this->assignmentRepository = new AssignmentRepository();
  }

  public function update(IActionScope $action)
  {
  }

  public function insert(IActionScope $action)
  {
    /**
     * @var Bundle $item
     */
    $items = $action->getItems();
    $productIdManager = new ProductIdManager();
    foreach($items as $item)
    {
      $productIdManager->add($item->getProperty('syncId'));
    }

    $partData = [];
    foreach($items as $item)
    {
      $productId = $productIdManager->getIdByFieldIndex($item->getProperty('syncId'));
      $partData[$productId][] = $item->getItems();
    }

    $this->assignmentRepository->replacePart($partData);
  }

  public function delete(IActionScope $action)
  {
  }

}