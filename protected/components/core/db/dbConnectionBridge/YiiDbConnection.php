<?php
namespace argilla\core\db\dbConnectionBridge;

class YiiDbConnection implements DbConnectionInterface
{
  private $dbConnection;

  public function __construct($dbConnection = null)
  {
    if( !$dbConnection )
      $dbConnection = \Yii::app()->db;

    $this->dbConnection = $dbConnection;
  }

  public function getDbConnection()
  {
    return $this->dbConnection;
  }
}