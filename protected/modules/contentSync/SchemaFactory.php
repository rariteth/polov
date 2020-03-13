<?php
namespace argilla\modules\contentSync;

use Yii;

class SchemaFactory
{
  /**
   * @param $configPath
   *
   * @return ContentSyncSchema
   * @throws \CException
   */
  public function createByConfig($configPath)
  {
    if( !file_exists($configPath) )
      throw new \RuntimeException('Файл не найден');

    $configPath = require $configPath;
    $dbConnectionFrom = Yii::createComponent(array_merge(['class' => 'CDbConnection'], $configPath['dbFrom']));
    $dbConnectionTo = Yii::createComponent(array_merge(['class' => 'CDbConnection'], $configPath['dbTo']));

    $syncSchema = new ContentSyncSchema();
    $syncSchema->setFrom($dbConnectionFrom);
    $syncSchema->setTo($dbConnectionTo);

    foreach($configPath['schema'] as $schema)
    {
      $checkForeignKey = isset($schema['checkForeignKey']) ? boolval($schema['checkForeignKey']) : true;
      $syncSchema->addSchema($schema['tableFrom'], $schema['tableTo'], $schema['fields'], $checkForeignKey);
    }

    return $syncSchema;
  }
}