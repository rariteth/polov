<?php
namespace argilla\core\db\dbConnectionBridge;

interface DbConnectionInterface
{
  public function __construct($dbConnection);

  public function getDbConnection();
}