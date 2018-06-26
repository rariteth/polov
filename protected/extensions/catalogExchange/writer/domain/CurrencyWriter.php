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
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\IWriter;

class CurrencyWriter implements IWriter
{
  const DATA_TYPE = 'currency';

  private $repository;

  public function __construct()
  {
    $this->repository = new CurrencyRepository();
  }

  public function update(IWriteAction $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IWriteAction $action)
  {
    $this->repository->insertCurrencies($action->getItems());
  }

  public function delete(IWriteAction $action)
  {
    // TODO: Implement delete() method.
  }

}