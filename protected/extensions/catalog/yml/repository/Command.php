<?php

namespace argilla\catalog\yml\repository;

use CDbConnection;
use CDbCommand;

trait Command
{
  /** @var CDbConnection */
  private $dbConnection;
  
  public function __construct(CDbConnection $dbConnection)
  {
    $this->dbConnection = $dbConnection;
  }

  /**
   * @param $table
   * @param string | null $conditions
   * @param array $params
   * @return CDbCommand
   */
  private function find($table, $conditions = null, array $params = []): CDbCommand
  {
    $command = $this->command()->from($table);
    if($conditions !== null) {
      $command->where($conditions, $params);
    }
    return $command;
  }

  /**
   * @param string | null $query
   * @return CDbCommand
   */
  private function command($query = null): CDbCommand
  {
    return new CDbCommand($this->dbConnection, $query);
  }
}