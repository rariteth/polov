<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class BRemaindersBehavior
 * @property BOffer $owner
 */
class BRemaindersBehavior extends SActiveRecordBehavior
{
  /**
   * @var RemainderList
   */
  protected $remainderList;

  protected $remainderManager;

  public function getRemainder($warehouseId)
  {
    $remainderManager = $this->getRemainderManager();

    if( $warehouse = Arr::get($remainderManager->getWarehouses(), $warehouseId) )
      return $this->getRemainderList()->getAmount($warehouse, $this->owner);

    return '';
  }

  /**
   * @return RemainderManager
   */
  public function getRemainderManager()
  {
    if( is_null($this->remainderManager)  )
      $this->remainderManager = new RemainderManager();

    return $this->remainderManager;
  }

  /**
   * @return RemainderList
   */
  public function getRemainderList()
  {
    if( is_null($this->remainderList) )
    {
      $this->setRemainderList($this->getRemainderManager()->createRemainderListByOffers(array($this->owner)));
    }

    return $this->remainderList;
  }

  public function setRemainderList($remainderList)
  {
    $this->remainderList = $remainderList;
  }

}