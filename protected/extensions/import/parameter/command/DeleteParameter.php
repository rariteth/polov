<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\parameter\command;

use argilla\core\command\AbstractCommand;
use argilla\core\command\ICommand;
use argilla\import\parameter\repository\ProductParameterRepository;
use argilla\catalog\dto\Parameter;
use Iterator;

class DeleteParameter extends AbstractCommand implements ICommand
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
    $item = reset($this->iterator);

    if( $item instanceof Parameter )
    {
      $this->repository->deletePartParameters($this->iterator);
    }
  }
}