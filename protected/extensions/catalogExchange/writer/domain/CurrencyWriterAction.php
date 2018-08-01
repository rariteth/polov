<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\catalog\dto;

use argilla\ext\catalogExchange\repository\CurrencyRepository;
use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;

class CurrencyWriterAction implements IWriterAction
{
  private $repository;

  public function __construct()
  {
    $this->repository = new CurrencyRepository();
  }

  public function update(IActionScope $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IActionScope $action)
  {
    $this->repository->insertCurrencies($action->getItems());
  }

  public function delete(IActionScope $action)
  {
    // TODO: Implement delete() method.
  }

}