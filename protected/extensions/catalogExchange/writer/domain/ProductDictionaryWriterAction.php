<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;

class ProductDictionaryWriterAction implements IWriterAction
{
  private $repository;

  public function __construct()
  {
    $this->repository = new ProductDictionaryRepository();
  }

  public function update(IActionScope $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IActionScope $action)
  {
    $this->repository->insertByClass($action->getItems());
  }

  public function delete(IActionScope $action)
  {
    // TODO: Implement delete() method.
  }
}