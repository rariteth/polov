<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\product\command;

use argilla\import\product\repository\ProductDictionaryRepository;
use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;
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