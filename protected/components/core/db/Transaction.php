<?php

namespace argilla\core\db;

use argilla\core\traits\Singleton;
use Yii;

/**
 * Class Transaction
 * @method static self getInstance()
 */
class Transaction
{
  use Singleton;

  protected $useCurrentTransaction;

  protected $autoCommitState;

  public function beginTransaction()
  {
    if( Yii::app()->db->getCurrentTransaction() && is_null($this->useCurrentTransaction) )
    {
      $this->useCurrentTransaction = false;
      return;
    }

    if( is_null($this->useCurrentTransaction) )
    {
      Yii::app()->db->beginTransaction();
      $this->useCurrentTransaction = true;
      $this->autoCommitState = Yii::app()->db->autoCommit;
      Yii::app()->db->autoCommit = false;
    }
  }

  public function commitTransaction()
  {
    if( $this->useCurrentTransaction )
    {
      Yii::app()->db->currentTransaction->commit();
      $this->useCurrentTransaction = null;
      Yii::app()->db->autoCommit = $this->autoCommitState;
    }
  }

  public function rollbackTransaction()
  {
    if( $this->useCurrentTransaction )
    {
      Yii::app()->db->currentTransaction->rollback();
      $this->useCurrentTransaction = null;
      Yii::app()->db->autoCommit = $this->autoCommitState;
    }
  }
}