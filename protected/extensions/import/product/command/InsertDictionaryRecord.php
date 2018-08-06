<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\command;

use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\command\ICommand;
use argilla\ext\command\AbstractCommand;
use Iterator;

class InsertDictionaryRecord extends AbstractCommand implements ICommand
{
  private $repository;

  private $iterator;

  public function __construct(ProductDictionaryRepository $repository, Iterator $iterator)
  {
    $this->repository = $repository;
    $this->iterator = $iterator;
  }

  public function execute()
  {
    $this->repository->insertByClass($this->iterator);
  }
}