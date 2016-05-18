<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importComponents.*');

class CsvImport extends AbstractImport
{
  public function run()
  {
    $this->writer->clear();

    $this->reader->start();
    $this->reader->processFiles(ImportHelper::getFiles('f/prices'));
    $this->reader->finish();
  }

  protected function createWriter()
  {
    $productWriter = new ImportProductWriter($this->logger);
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
    $productWriter->uniqueAttribute = 'id';
    $productWriter->assignmentTree = array('type_id' => 'section_id', 'collection_id' => 'type_id');
    $productWriter->assignment = array('section_id', 'type_id', 'collection_id', 'category_id');

    return $productWriter;
  }

  protected function createAggregator()
  {
    $productAggregator = new ProductAggregator($this->writer);

    $productAggregator->assignmentDelimiter = '@';
    $productAggregator->parameterVariantsDelimiter = '@';
    $productAggregator->collectItemBufferSize = 100;

    $productAggregator->groupByColumn = ImportHelper::lettersToNumber('a');
    $productAggregator->product = ImportHelper::convertColumnIndexes(array(
      'id' => 'a',
      'name' => 'm',
      'name_alternative' => 'm',
      'articul' => 'd',
      'price' => array('o', 'value' => 0),
      'url' => 'm', // по названию
      'notice' => 'r',
      'content' => array('s', 'callback' => function($value, $data) { return nl2br($value);}),
      'visible' => array('q', 'value' => 0),
      'dump' => array('p', 'value' => 0),
      'external_id' => 'a',
      'model' => 'k'
    ));
    $productAggregator->basketParameter = array(ImportHelper::lettersToNumber('n'));
    $productAggregator->assignment = ImportHelper::convertColumnIndexes(array(
      'section_id' => 'g',
      'type_id' => 'h',
      'collection_id' => 'i',
      'category_id' => 'j',
    ));

    $productAggregator->parameter = ImportHelper::convertColumnIndexes(ImportHelper::getLettersRange('t-ff'));
    $productAggregator->parameterCommon = ImportHelper::convertColumnIndexes(ImportHelper::getLettersRange('t-x'));

    return $productAggregator;
  }

  protected function createReader()
  {
    $csvReader = new ImportCsvReader($this->logger, $this->aggregator);
    $csvReader->csvDelimiter = ',';
    $csvReader->headerRowIndex = 1;
    $csvReader->skipTopRowAmount = 1;

    return $csvReader;
  }
}