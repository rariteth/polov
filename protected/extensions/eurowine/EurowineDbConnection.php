<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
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
    $command = $this->builder->createFindCommand(self::$tableWarehouse, new CDbCriteria());
    return $command->queryAll();
  }

  public function getPrices($uidList = null)
  {
    $criteria = new CDbCriteria();
    $criteria->select = ['a.code AS code', 'p.price AS price', 'p.price_old AS price_old'];
    $criteria->join = ' JOIN '.self::$tableAssortment.' AS a ON p.assortment_id = a.id';
    $criteria->addInCondition('a.code', $uidList);

    $command = $this->builder->createFindCommand(self::$tablePrice, $criteria);

    return $command->queryAll();
  }

  public function getRemainders($uidList = null)
  {
    $criteria = new CDbCriteria();
    $criteria->select = ['a.code AS code', 'w.s_storage AS s_storage', 'w.res_count AS res_count'];
    $criteria->join = ' JOIN '.self::$tableAssortment.' AS a ON p.assortment_id = a.id';
    $criteria->addInCondition('a.code', $uidList);

    $sql = 'SELECT a.code AS code, w.s_storage AS s_storage, w.res_count AS res_count FROM dbo.t_remained_quantity (0,0) AS w';
    $sql .= ' JOIN '.self::$tableAssortment.'  AS a ON w.assortment_id = a.id';
    $sql .= ' WHERE '.SqlHelper::createFastInCondition('a.code', $uidList, SqlHelper::STRING_TYPE);

    $params = [];
    $command = $this->builder->createSqlCommand($sql, $params);

    return $command->queryAll();
  }
}