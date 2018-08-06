<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace  argilla\ext\catalogExchange\command;
use argilla\ext\catalogExchange\handler\ProductIdManager;
use argilla\ext\catalogExchange\repository\AssignmentRepository;
use argilla\ext\command\ICommand;
use argilla\ext\command\AbstractCommand;
use argilla\ext\reader\Bundle;
use Iterator;

class ReplaceAssignment extends AbstractCommand implements ICommand
{
  /**
   * @var AssignmentRepository
   */
  private $repository;

  /**
   * @var Iterator
   */
  private $iterator;

  public function __construct(Iterator $iterator)
  {
    $this->repository = new AssignmentRepository;
    $this->iterator = $iterator;
  }

  public function execute()
  {
    /**  @var Bundle $item */
    $productIdManager = new ProductIdManager();
    foreach($this->iterator as $item)
    {
      $productIdManager->add($item->getProperty('syncId'));
    }

    $partData = [];
    foreach($this->iterator as $item)
    {
      $productId = $productIdManager->getIdByFieldIndex($item->getProperty('syncId'));
      $partData[$productId][] = $item->getItems();
    }

    $this->repository->replacePart($partData);
  }
}