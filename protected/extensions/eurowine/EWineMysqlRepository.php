<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class EWineMysqlRepository implements EurowineDbConntctionInterface
{
  /** @var  CDbConnection */
  private $db;

  public function __construct()
  {
    $this->db = new CDbConnection('mysql:host=localhost;dbname=wine', 'prog', '123');
    $this->db->charset = 'utf8';
  }

  public function getWarehouses()
  {
    return $this->db->createCommand()->select()->from('s_storages')->queryAll();
  }

  public function getPrices($uidList = null)
  {
    return $this->db->createCommand()->select()->from('prices')->where(['in', 'id_assortment', $uidList])->queryAll();
  }

  public function getRemainders($uidList = null)
  {
    return $this->db->createCommand()->select()->from('remainders')->where(['in', 'id_assortment', $uidList])->queryAll();
  }

  public function getProviders($uidList = null)
  {
    // TODO: Implement getProviders() method.
  }

  public function getAssortment($uidList = null)
  {
    $command = $this->db->createCommand()->from('assortment');
    if($uidList !== null)
      $command->where(['in', 'id', $uidList]);
    return $command->queryAll();
  }
}