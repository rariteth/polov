<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\command;

use Yii, CDbCommandBuilder, CDbException, Exception;
use CurrentTransaction, DaoProduct, DaoAssignment;

Yii::import('share.components.CurrentTransaction');
Yii::import('share.components.dao.DaoProduct');
Yii::import('share.components.dao.DaoAssignment');

class CollectionCommand
{
  private $commandBuilder;

  private $transaction;

  /**
   * CollectionCommand constructor.
   * @throws CDbException
   */
  public function __construct()
  {
    $this->commandBuilder = new CDbCommandBuilder(Yii::app()->db->getSchema());
    $this->transaction = new CurrentTransaction();
  }

  public function updateProductDump()
  {
    $this->transaction->beginTransaction();
    $collectionTable = '{{product_collection}}';
    $sql = 'UPDATE `'.DaoProduct::PRODUCT_TABLE.'` SET `dump` = :dump WHERE id IN (SELECT product_id FROM `'.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE.'` WHERE collection_id IN (SELECT id FROM `'.$collectionTable.'` WHERE `dump` = :dump))';
    try
    {
      $this->commandBuilder->createSqlCommand($sql, [':dump' => 1])->execute();
      $this->commandBuilder->createSqlCommand($sql, [':dump' => 0])->execute();
      $this->transaction->commitTransaction();
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
    }
  }

  /**
   * @throws CDbException
   */
  public function refreshAssignmentVisible()
  {
    $dao = new DaoAssignment();
    $dao->refreshAssignmentVisible();
  }

  public function updateProductHidePrice()
  {
    $this->transaction->beginTransaction();
    $collectionTable = '{{product_collection}}';
    $sql = 'UPDATE `'.DaoProduct::PRODUCT_TABLE.'` SET `hide_price` = :value WHERE id IN (SELECT product_id FROM `'.DaoAssignment::PRODUCT_ASSIGNMENT_TABLE.'` WHERE collection_id IN (SELECT id FROM `'.$collectionTable.'` WHERE `hide_prices` = :value))';
    try
    {
      $this->commandBuilder->createSqlCommand($sql, [':value' => 1])->execute();
      $this->commandBuilder->createSqlCommand($sql, [':value' => 0])->execute();
      $this->transaction->commitTransaction();
    }
    catch(Exception $e)
    {
      $this->transaction->rollbackTransaction();
    }
  }
}