<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class EWineMysqlRepository implements EurowineDbConntctionInterface
{
  /** @var  CDbConnection */
  private $db;

  public function __construct(CDbConnection $db)
  {
    $this->db = $db;
  }

  public function getWarehouses()
  {
    return $this->db->createCommand()->select()->from('storages')->queryAll();
  }

  public function getPrices($uidList = null)
  {
    return $this->db->createCommand()->select()->from('prices')->where(['in', 'id_assortment', $uidList])->queryAll();
  }

  public function getRemainders($uidList = null)
  {
    return $this->db->createCommand()->select()->from('remainders')->where(['in', 'id_assortment', $uidList])->queryAll();
  }
}