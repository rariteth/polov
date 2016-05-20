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
  public function run()
  {
    $this->reader->run();
  }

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
    $productAggregator = new ProductAggregator($this->writer);

    $productAggregator->assignmentDelimiter = '@';
    $productAggregator->parameterVariantsDelimiter = '@';
    $productAggregator->collectItemBufferSize = 1000;

    //$productAggregator->groupByColumn = 'id';
    $productAggregator->product = array(
      'name' => 'name',
      'name_alternative' => 'full_name',
      'articul' => 'articul',
      //'price' => array('o', 'value' => 0),
      'url' => 'id', // по названию
      'notice' => 'notice',
      //'content' => array('s', 'callback' => function($value, $data) { return nl2br($value);}),
      'visible' => array('visible', 'defaultValue' => 1),
      //'dump' => array('p', 'value' => 0),
      'sync_id' => 'id',
    );

    //$productAggregator->basketParameter = array(ImportHelper::lettersToNumber('n'));
    $productAggregator->assignment = array(
      'section_id' => 'group_0',
      'type_id' => 'group_1',
      'collection_id' => 'group_2',
      'category_id' => 'brand',
    );

    $productAggregator->parameter = ImportHelper::convertColumnIndexes(ImportHelper::getLettersRange('t-ff'));
    //$productAggregator->parameterCommon = ImportHelper::convertColumnIndexes(ImportHelper::getLettersRange('t-x'));

    return $productAggregator;
  }

  protected function createReader()
  {
    $reader = new TemporaryTableReader($this->logger);
    $reader->setAggregator($this->aggregator);

    return $reader;
  }
}