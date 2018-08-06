<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\command;
use argilla\ext\catalogExchange\repository\ProductDictionaryRepository;
use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\command\ICommand;
use Iterator;

class ProductCommandFactory
{
  /**
   * @param ProductRepository $repository
   * @param Iterator $iterator
   *
   * @return ICommand
   */
  public function createInsertProductCommand(ProductRepository $repository, Iterator $iterator)
  {
    return new InsertRecord($repository, $iterator);
  }

  /**
   * @param ProductRepository $repository
   * @param Iterator $iterator
   *
   * @return ICommand
   */
  public function createUpdateProductCommand(ProductRepository $repository, Iterator $iterator)
  {
    return new UpdateRecord($repository, $iterator);
  }

  /**
   * @param ProductDictionaryRepository $repository
   * @param Iterator $iterator
   *
   * @return ICommand
   */
  public function createInsertProductDictionaryCommand(ProductDictionaryRepository $repository, Iterator $iterator)
  {
    return new InsertDictionaryRecord($repository, $iterator);
  }
}