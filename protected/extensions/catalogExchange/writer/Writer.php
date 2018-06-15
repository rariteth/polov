<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer;

class Writer implements IWriter
{
  private $dao;

  public function __construct()
  {
    $this->dao = new \DaoProduct();
  }

  public function write($data)
  {
    $insertor = $this->dao->createInsertor();
    $insertor->setAttributesList($data);
    $insertor->save(true);
    $e = 1;
    //$this->dao->insertProduct($data);
  }
}