<?php

namespace argilla\modules\contentSync;

use CDbConnection;

class ContentSyncSchema
{
  private $dbConnectionFrom;

  private $dbConnectionTo;

  private $syncSchema;

  public function setFrom(CDbConnection $dbConnection)
  {
    $this->dbConnectionFrom = $dbConnection;
  }

  public function setTo(CDbConnection $dbConnection)
  {
    $this->dbConnectionTo = $dbConnection;
  }

  public function addSchema($tableFrom, $tableTo, array $fields, $checkForeignKey)
  {
    $this->syncSchema[] = new SchemaElement($tableFrom, $tableTo, $fields, $checkForeignKey);

  }

  /**
   * @return CDbConnection
   */
  public function dbConnectionFrom()
  {
    return $this->dbConnectionFrom;
  }

  /**
   * @return CDbConnection
   */
  public function dbConnectionTo()
  {
    return $this->dbConnectionTo;
  }

  /**
   * @return SchemaElement[]
   */
  public function getSchemaList()
  {
    return $this->syncSchema;
  }
}