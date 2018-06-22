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
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\IWriter;
use argilla\ext\reader\Bundle;

class AssignmentWriter implements IWriter
{
  const DATA_TYPE = 'assignment';

  /**
   * @var AssignmentRepository
   */
  private $assignmentRepository;

  public function __construct()
  {
    $this->assignmentRepository = new AssignmentRepository();
  }

  public function update(IWriteAction $action)
  {
  }

  public function insert(IWriteAction $action)
  {
    /**
     * @var Bundle $item
     */
    $items = $action->getItems();
    $productIdManager = new ProductIdManager();
    foreach($items as $item)
    {
      $productIdManager->addSyncId($item->getProperty('syncId'));
    }

    $partData = [];
    foreach($items as $item)
    {
      $productId = $productIdManager->getIdBySyncId($item->getProperty('syncId'));
      $partData[$productId][] = $item->getItems();
    }

    $this->assignmentRepository->replacePart($partData);
  }

  public function delete(IWriteAction $action)
  {
  }

}