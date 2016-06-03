<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.new.importFromTempTable.config.*');

class ImportFromTempTable extends AbstractImport
{
  protected function createWriter()
  {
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
    );
    $clearTable->clear();

    $writer = new Writer($this->logger);
    $config = new TempTableWriterConfig();
    $writer->setConfig($config);

    return $writer;
  }

  protected function createAggregator(InterfaceWriter $writer)
  {
    $aggregator = new TempTableAggregator($this->logger);
    $aggregator->setWriter($writer);
    $aggregator->setConfig(new TempTableAggregatorConfig());

    return $aggregator;
  }

  protected function createReader(InterfaceAggregator $aggregator)
  {
    $reader = new TempTableReader($this->logger);
    $reader->setAggregator($aggregator);

    return $reader;
  }
}