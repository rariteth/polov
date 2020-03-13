<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SqlIterator');

abstract class AbstractSqlIterator extends SqlIterator
{
  public function __construct(CDbCriteria $criteria, $table, $chunkSize, CDbConnection $dbConnection = null)
  {
    parent::__construct($criteria, $table, $chunkSize, $dbConnection);

    $this->init();
  }

  protected function init()
  {

  }

  abstract protected function clearCache();

  abstract protected function afterFetchData();

  protected function fetchData(array $data)
  {
    $this->clearCache();
    parent::fetchData($data);
    $this->afterFetchData();
  }
}