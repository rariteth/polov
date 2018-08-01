<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;

class ProductWriterAction implements IWriterAction
{
  private $productRepository;

  public function __construct()
  {
    $this->productRepository = new ProductRepository();
  }

  public function update(IActionScope $action)
  {
    $this->productRepository->updateProducts($action->getItems());
  }

  public function insert(IActionScope $action)
  {
    $this->productRepository->insertProducts($action->getItems());
  }

  public function delete(IActionScope $action)
  {
    // TODO: Implement deleter() method.
  }
}