<?php

namespace argilla\modules\viewCounter;

use argilla\core\traits\Singleton;

/**
 * Class ViewCounter
 * @method static self getInstance()
 */
class ViewCounter
{

  use Singleton;

  protected $modelName;

  protected $modelPrimaryKey;

  protected $dao;

  protected $amountCache;

  public function __construct($model)
  {
    $this->modelName = get_class($model);
    $this->modelPrimaryKey = $model->primaryKey;
    $this->dao = new \DaoCommon('{{view_counter}}');
  }

  public function increase(): void
  {
    $amount = $this->getAmount();
    if( $amount )
      $this->dao->update(['model' => $this->modelName, 'primary_key' => $this->modelPrimaryKey], ['amount' => $amount + 1]);
    else
      $this->dao->insert(['model' => $this->modelName, 'primary_key' => $this->modelPrimaryKey, 'amount' => $amount + 1]);
  }

  public function getAmount($refresh = false): int
  {
    if( is_null($this->amountCache) || $refresh )
    {
      $record = $this->dao->getOne(['model' => $this->modelName, 'primary_key' => $this->modelPrimaryKey]);

      $this->amountCache = empty($record) ? 0 : $record['amount'];
    }

    return  $this->amountCache;
  }

  public function increaseAndGetAmount(): int
  {
    $this->increase();
    return $this->getAmount();
  }
}