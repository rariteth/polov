<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\command;

use argilla\ext\command\AbstractCommand;
use argilla\ext\command\ICommand;
use argilla\ext\parameterExchange\repository\ProductParameterRepository;
use argilla\catalog\dto\Parameter;
use Iterator;

class InsertParameter extends AbstractCommand implements ICommand
{
  private $repository;

  private $iterator;

  public function __construct(ProductParameterRepository $repository, Iterator $iterator)
  {
    $this->repository = $repository;
    $this->iterator = $iterator;
  }

  public function execute()
  {
    $this->repository->insertPartParameters($this->iterator);
  }
}