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
    $sql = 'SELECT a.code AS code, p.price AS price, p.price_old AS price_old FROM '.self::$tablePrice.' AS p';
    $sql .= ' JOIN '.self::$tableAssortment.' AS a ON p.id_assortment = a.id';
    $sql .= ' WHERE '.SqlHelper::createFastInCondition('a.code', $uidList, SqlHelper::STRING_TYPE);

    $command = $this->builder->createSqlCommand($sql);
    return $command->queryAll();
  }

  public function getRemainders($uidList = null)
  {
    $sql = 'SELECT a.code AS code, w.s_storage AS s_storage, w.res_count AS res_count FROM dbo.t_remained_quantity (0,0) AS w';
    $sql .= ' JOIN '.self::$tableAssortment.'  AS a ON w.id_assortment = a.id';
    $sql .= ' WHERE '.SqlHelper::createFastInCondition('a.code', $uidList, SqlHelper::STRING_TYPE);

    $command = $this->builder->createSqlCommand($sql);

    return $command->queryAll();
  }
}