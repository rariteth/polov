<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class RemainderWriter extends AbstractLogClass
{
  protected $warehouses;

  /**
   * @var DaoWarehousesBehaviors
   */
  protected $dao;

  /**
   * @var ManyRecordInserter
   */
  protected $remaindersInsertor;

  /**
   * @var ManyRecordInserter
   */
  protected $warehousesInsertor;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function setWarehouses($warehouses = array())
  {
    if( !isset($this->warehouses) )
    {
      $this->warehouses = $warehouses;
      foreach($this->warehouses as $warehouse)
      {
        $this->warehousesInsertor->addAttributes($warehouse);
      }
      $this->warehousesInsertor->save(true);
    }
  }

  public function refreshRemainders($remainders)
  {
    $this->remaindersInsertor->setAttributesList($remainders);
    $this->remaindersInsertor->save(true);
  }

  public function init()
  {
    $this->dao = new DaoWarehousesBehaviors();
    $this->dao->init();

    $this->remaindersInsertor = $this->dao->createRemaindersInsertor();
    $this->warehousesInsertor = $this->dao->createWarehousedInsertor();
  }

  public function finish()
  {
  }
}