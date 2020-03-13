<?php
namespace argilla\modules\contentSync;

use DaoCommon, Arr, CDbCriteria;

class ContentSync
{
  public function run(ContentSyncSchema $schema)
  {
    $this->validateSchema($schema);
    $this->sync($schema);
  }

  /**
   * @param ContentSyncSchema $schema
   *
   * @throws \CDbException
   */
  protected function sync(ContentSyncSchema $schema)
  {
    foreach($schema->getSchemaList() as $schemaElement)
    {
      try
      {
        $fromTable = $schema->dbConnectionFrom()->getSchema()->getTable($schemaElement->getTableFrom());
        $toTable = $schema->dbConnectionTo()->getSchema()->getTable($schemaElement->getTableTo());
        $daoFrom = new \DaoCommon($fromTable->name, $schema->dbConnectionFrom());
        $daoTo = new \DaoCommon($toTable->name, $schema->dbConnectionTo());

        if( !$schemaElement->isCheckForeignKey() )
          $schema->dbConnectionTo()->getSchema()->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();

        echo 'fromTable: '.$fromTable->name.', toTable: '.$toTable->name.PHP_EOL;
        $this->syncTables($daoFrom, $daoTo, $fromTable->primaryKey, $toTable->primaryKey, $schemaElement->getFields());

        if( !$schemaElement->isCheckForeignKey() )
          $schema->dbConnectionTo()->getSchema()->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
      }
      catch(\Exception $exception)
       {
         //echo $exception->getMessage();
         throw $exception;
      }
    }
  }

  /**
   * @param DaoCommon $daoFrom
   * @param DaoCommon $daoTo
   * @param $pkFrom
   * @param $pkTo
   * @param $fields
   *
   * @throws \Exception
   */
  protected function syncTables(DaoCommon $daoFrom, DaoCommon $daoTo, $pkFrom, $pkTo, $fields)
  {
    $criteria = new CDbCriteria();
    $criteria->select = $pkTo;

    $idList = array_keys(Arr::indexBy($daoTo->getAllCriteria($criteria), $pkTo));

    $criteriaNewRecords = new CDbCriteria();
    $criteriaNewRecords->addNotInCondition($pkFrom, $idList);

    //$criteriaUpdateRecords = new CDbCriteria();
    //$criteriaUpdateRecords->addInCondition($fromTable->primaryKey, $idList);

    $iterator = $daoFrom->createIterator($criteriaNewRecords);
    $insertor = $daoTo->createInsertor(300);
    foreach($iterator as $item)
    {
      $attributes = [];
      foreach($fields as $fieldFrom => $fieldTo)
      {
        $attributes[$fieldTo] = $item[$fieldFrom];
      }

      $insertor->addAttributes($attributes);
      $insertor->save();
    }

    $insertor->save(true);
  }

  protected function validateSchema(ContentSyncSchema $schema)
  {
    foreach($schema->getSchemaList() as $item)
    {
      $fromTable = $schema->dbConnectionFrom()->getSchema()->getTable($item->getTableFrom());
      $toTable = $schema->dbConnectionTo()->getSchema()->getTable($item->getTableTo());

      foreach($item->getFields() as $fieldFrom => $fieldTo)
      {
        if( !$fromTable->getColumn($fieldFrom) )
          throw new \RuntimeException('Не найдено поле "'.$fieldFrom.'" в таблице "'.$fromTable->name.'"');

        if( !$toTable->getColumn($fieldTo) )
          throw new \RuntimeException('Не найдено поле "'.$fieldTo.'" в таблице "'.$toTable->name.'"');
      }
    }
  }
}
