<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\command;

use argilla\ext\parameterExchange\repository\ProductParameterRepository;
use Iterator;

class ParameterCommandFactory
{
  private $repository;

  public function __construct()
  {
    $this->repository = new ProductParameterRepository();
  }

  public function createInsertParameterName(Iterator $iterator)
  {
    return new InsertParameterName($this->repository, $iterator);
  }

  public function createInsertParameterVariant(Iterator $iterator)
  {
    return new InsertParameterVariant($this->repository, $iterator);
  }

  public function createInsertParameter(Iterator $iterator)
  {
    return new InsertParameter($this->repository, $iterator);
  }

  public function createDeleteParameter(Iterator $iterator)
  {
    return new DeleteParameter($this->repository, $iterator);
  }
}