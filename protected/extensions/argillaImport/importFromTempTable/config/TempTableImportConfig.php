<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.import.*');
class TempTableImportConfig extends AbstractImportConfig
{
  public function init()
  {
    parent::init();

    $clearTable = new ClearTable($this->logger);
    $clearTable->clear = true;
    $clearTable->clearTables = array(
      '{{product}}',
      '{{product_assignment}}',
      '{{product_param}}',
      '{{product_param_variant}}',
      '{{product_tree_assignment}}',
      '{{product_partition}}',
      '{{product_section}}',
      '{{product_year}}',
      '{{product_type}}',
      '{{product_category}}',
      '{{product_collection}}',
      '{{product_param_name}}',
      '{{product_offer_param}}',
      '{{product_offer}}',
    );
    $clearTable->clear();
  }

  public function getImportType()
  {
    return ImportCreator::FROM_TEMPORARY_TABLES;
  }

  public function createWriterConfig()
  {
    return new TempTableWriterConfig();
  }

  public function createAggregatorConfig()
  {
    return new TempTableAggregatorConfig();
  }

  public function createReaderConfig()
  {
    return new TempTableReaderConfig();
  }
}