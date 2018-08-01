<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\tests\unit\components;

use Iterator;

class CollectionImportWithTestIterator extends \argilla\ext\catalogExchange\CollectionImport
{
  /**
   * @var Iterator
   */
  protected $testIterator;

  /**
   * @param mixed $testIterator
   */
  public function setTestIterator(Iterator $testIterator)
  {
    $this->testIterator = $testIterator;
  }


  protected function createIterator($csvConfig)
  {
    try
    {
      $iterator = $this->testIterator;
    }
    catch(\Exception $e)
    {
      throw $e;
    }
    return $iterator;
  }
}