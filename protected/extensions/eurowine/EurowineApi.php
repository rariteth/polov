<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.eurowine.*');


class EurowineApi
{
  /**
   * @var EurowineDbConntctionInterface
   */
  private $dataSource;

  public function __construct()
  {
    $this->dataSource = new EurowineDbConnection();
    //$this->dataSource = new EWineMysqlRepository();
  }

  public function getWarehouses()
  {
    return $this->dataSource->getWarehouses();
  }

  public function getPrices($uidList = null)
  {
    return $this->dataSource->getPrices($uidList);
  }

  public function getRemainders($uidList = null)
  {
    return $this->dataSource->getRemainders($uidList);
  }

  public function getProviders($uidList = null)
  {
    return $this->dataSource->getProviders($uidList);
  }

  public function getAssortment($uidList = null)
  {
    return $this->dataSource->getAssortment($uidList);
  }

  public function executeSqlQuery($sql)
  {
    return $this->dataSource->executeSqlQuery($sql);
  }
}