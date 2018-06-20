<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\IWriter;

class ProductWriter implements IWriter
{
  const DATA_TYPE = 'product';

  private $productRepository;

  public function __construct()
  {
    $this->productRepository = new ProductRepository();
  }

  public function update(IWriteAction $action)
  {
    $this->productRepository->updateProducts($action->getItems());
  }

  public function insert(IWriteAction $action)
  {
    $this->productRepository->insertProducts($action->getItems());
  }

  public function delete(IWriteAction $action)
  {
    // TODO: Implement deleter() method.
  }
}