<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');

class CsvImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvAggregatorConfig();

/*    $configTemplate .= PHP_EOL.'[product]'.PHP_EOL;
    $configTemplate .= ';Формат: '.PHP_EOL;
    $configTemplate .= ';Пример:'.PHP_EOL;
    $configTemplate .= ';id = ИД'.PHP_EOL;
    $configTemplate .= ';name = Название'.PHP_EOL;
    $configTemplate .= ';url = Url@url'.PHP_EOL;

    $configTemplate .= PHP_EOL.'[assignments]'.PHP_EOL;
    $configTemplate .= ';Пример:'.PHP_EOL;
    $configTemplate .= ';section_id = Раздел'.PHP_EOL;
    $configTemplate .= ';type_id = Тип'.PHP_EOL;
    $configTemplate .= ';category_id = Бренд'.PHP_EOL;

    $configTemplate .= PHP_EOL.'[parameters]'.PHP_EOL;
    $configTemplate .= ';Формат: Название по умолчанию = [новое название][@type:(text|checkbox)][@groupAssignment:section_id][@paramNameSyncId:value][@paramNameId:value]'.PHP_EOL;
    $configTemplate .= ';Пример:'.PHP_EOL;
    $configTemplate .= ';Вес = text'.PHP_EOL;
    $configTemplate .= ';Размер = checkbox'.PHP_EOL;    */

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new CsvWriterConfig();
    $writerConfig->setAssignmentStructure(array(
      'section_id' => 'partition_id',
      'type_id' => 'section_id',
      'collection_id' => 'type_id'
    ));

    $writerConfig->setUniqueAttribute('sync_id');

    $writerConfig->addAllowedUpdateAttribute('url');
    $writerConfig->addAllowedUpdateAttribute('notice');
    $writerConfig->addAllowedUpdateAttribute('content');
    $writerConfig->addAllowedUpdateAttribute('price');
    $writerConfig->addAllowedUpdateAttribute('visible');

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    return new CsvReaderConfig();
  }

  public function getImportType()
  {
    return ImportCreator::FROM_CSV;
  }
}