<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace  argilla\ext\parameterExchange\writer;

use argilla\catalog\dto\Parameter;
use argilla\catalog\dto\ParameterName;
use argilla\catalog\dto\ParameterVariant;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;
use argilla\ext\parameterExchange\repository\ProductParameterRepository;

class ParameterWriterAction implements IWriterAction
{
  /**
   * @var ProductParameterRepository
   */
  private $repository;

  public function __construct()
  {
    $this->repository = new ProductParameterRepository();
  }

  public function update(IActionScope $action)
  {
  }

  /**
   * @param IActionScope $action
   *
   * @throws \CDbException
   */
  public function insert(IActionScope $action)
  {
    $items = $action->getItems();
    $item = reset($items);

    if( $item instanceof ParameterName )
    {
      foreach($items as $item)
        $this->repository->insertParameterName($item);
    }
    else if( $item instanceof ParameterVariant )
    {
      foreach($items as $item)
        $this->repository->insertParameterVariant($item);
    }
    else if( $item instanceof Parameter )
    {
      $this->repository->insertPartParameters($items);
    }
  }

  public function delete(IActionScope $action)
  {
    $items = $action->getItems();
    $item = reset($items);

    if( $item instanceof Parameter )
    {
      $this->repository->deletePartParameters($items);
    }
  }
}