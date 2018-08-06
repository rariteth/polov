<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace  argilla\import\product\command;
use argilla\import\product\handler\ProductIdManager;
use argilla\import\product\repository\AssignmentRepository;
use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;
use argilla\core\reader\Bundle;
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