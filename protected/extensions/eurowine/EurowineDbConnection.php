<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.extensions.eurowine.EurowineDbConntctionInterface');

class EurowineDbConnection implements EurowineDbConntctionInterface
{
  protected static $tableWarehouse = 'dbo.s_storages';

  protected static $tablePrice = 'dbo.prices';

  protected static $tableAssortment = 'dbo.assortment';

  protected static $tableProvider = 'dbo.p_storages';

  protected static $tableProviderInfo = 'dbo.dealers';

  /**
   * @var CDbConnection
   */
  private $dbConnection;

  /**
   * @var CDbCommandBuilder
   */
  private $builder;

  public function __construct()
  {
    $this->dbConnection = Yii::app()->dbMssql;
    $this->builder = $this->dbConnection->commandBuilder;
  }

  public function getWarehouses()
  {
    $command = $this->builder->createSqlCommand("SELECT * FROM ".self::$tableWarehouse);

    return $command->queryAll();
  }

  public function getPrices($uidList = null)
  {
    $sql = 'SELECT p.id_assortment, p.price AS price, p.price_old AS price_old, p.price_manual AS price_manual FROM '.self::$tablePrice.' AS p';
    $sql .= ' WHERE '.SqlHelper::createFastInCondition('p.id_assortment', $uidList, SqlHelper::STRING_TYPE);

    $command = $this->builder->createSqlCommand($sql);
    return $command->queryAll();
  }

  public function getRemainders($uidList = null)
  {
    $sql = 'SELECT w.id_assortment, w.id_dealer AS s_storage, w.count_assortment AS res_count FROM dbo.get_assortmentDiallers_quantity(0,0) AS w';
    //$sql = 'SELECT w.id_assortment, w.s_storage AS s_storage, w.res_count AS res_count FROM dbo.t_remained_quantity (0,0) AS w';

    if( !empty($uidList) )
      $sql .= ' WHERE '.SqlHelper::createFastInCondition('w.id_assortment', $uidList, SqlHelper::STRING_TYPE);

    $command = $this->builder->createSqlCommand($sql);

    return $command->queryAll();
  }

  public function getProviders($uidList = null)
  {
    $sql = 'SELECT id, name, delivery_day, criterion, site_visible  FROM '.self::$tableProviderInfo.' AS p';

    if( $uidList )
      $sql .= ' WHERE '.SqlHelper::createFastInCondition('p.id', $uidList, SqlHelper::STRING_TYPE);

    $command = $this->builder->createSqlCommand($sql);

    return $this->decodeData($command->queryAll());
  }

  public function getAssortment($uidList = null)
  {
    $sql = 'SELECT * FROM dbo.assortment AS a';

    if( !empty($uidList) )
      $sql .= ' WHERE '.SqlHelper::createFastInCondition('a.id', $uidList, SqlHelper::STRING_TYPE);

    $command = $this->builder->createSqlCommand($sql);

    return $this->decodeData($command->queryAll());
  }

  public function executeSqlQuery($sql)
  {
    $command = $this->builder->createSqlCommand($sql);

    return $this->decodeData($command->queryAll());
  }

  protected function decodeData($array)
  {
    $data = [];

    foreach($array as $collIndex => $rows)
    {
      foreach($rows as $rowIndex => $value)
      {
        $data[$collIndex][$rowIndex] = trim(iconv('ISO-8859-5', 'UTF-8', $value));
      }
    }

    return $data;
  }
}