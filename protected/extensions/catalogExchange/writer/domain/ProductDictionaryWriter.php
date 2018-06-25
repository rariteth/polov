<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\IWriter;

class ProductDictionaryWriter implements IWriter
{
  const DATA_TYPE = 'productDictionary';

  private $repository;

  public function __construct()
  {
    $this->repository = new ProductDictionaryRepository();
  }

  public function update(IWriteAction $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IWriteAction $action)
  {
    $this->repository->insertByClass($action->getItems());
  }

  public function delete(IWriteAction $action)
  {
    // TODO: Implement delete() method.
  }

}