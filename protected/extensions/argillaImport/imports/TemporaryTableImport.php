<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.imports.csv.*');
Yii::import('frontend.extensions.argillaImport.imports.temporary.*');


class TemporaryTableImport extends AbstractImport
{
  protected function createWriter()
  {
    $productWriter = new ProductWriter($this->logger);
    $productWriter->clear = true;
    $productWriter->clearTables = array(
      '{{product}}',
      '{{product_assignment}}',
      '{{product_param}}',
      '{{product_param_variant}}',
      '{{product_tree_assignment}}',
      '{{product_section}}',
      '{{product_type}}',
      '{{product_category}}',
      '{{product_collection}}',
      '{{product_param_name}}',
    );
    $productWriter->uniqueAttribute = 'sync_id';
    $productWriter->assignmentTree = array('type_id' => 'section_id', 'collection_id' => 'type_id');
    $productWriter->assignment = array('section_id', 'type_id', 'collection_id', 'category_id');

    return $productWriter;
  }

  protected function createAggregator()
  {
    $productAggregator = new CatalogAggregator();
    $productAggregator->setWriter($this->writer);
    $productAggregator->setConfig(new TemporaryAggregatorConfig());

    return $productAggregator;
  }

  protected function createReader()
  {
    $reader = new TemporaryTableReader($this->logger);
    $reader->setAggregator($this->aggregator);

    return $reader;
  }
}