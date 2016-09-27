<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.config.*');
Yii::import('frontend.extensions.argillaImport.components.reader.config.*');
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');
Yii::import('frontend.extensions.argillaImport.components.import.*');

Yii::import('frontend.extensions.argillaImport.importFromCsv.components.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.components.aggregate.*');
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.*');

class CsvImportConfig extends AbstractImportConfig
{
  public function createAggregatorConfig()
  {
    $aggregatorConfig = new CsvAggregatorConfig();
    $aggregatorConfig->setGroutIndex(0);

    return $aggregatorConfig;
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();
    $writerConfig->setAssignmentStructure(array(
      'section_id' => 'partition_id',
      'type_id' => 'section_id',
      'collection_id' => 'type_id'
    ));

    $writerConfig->setUniqueAttribute('sync_id');

    $writerConfig->addAllowedUpdateAttribute('name');
    $writerConfig->addAllowedUpdateAttribute('visible');
    $writerConfig->addAllowedUpdateAttribute('notice');
    $writerConfig->addAllowedUpdateAttribute('content');
    $writerConfig->addAllowedUpdateAttribute('url');
    //$writerConfig->addAllowedUpdateAttribute('position');
    $writerConfig->addAllowedUpdateAttribute('articul');
    $writerConfig->addAllowedUpdateAttribute('price');
    $writerConfig->addAllowedUpdateAttribute('unit');
    $writerConfig->addAllowedUpdateAttribute('name_1c');
    $writerConfig->addAllowedUpdateAttribute('name_market');
    $writerConfig->addAllowedUpdateAttribute('novelty');
    $writerConfig->addAllowedUpdateAttribute('hit');
    $writerConfig->addAllowedUpdateAttribute('sale');
    $writerConfig->addAllowedUpdateAttribute('action');
    //$writerConfig->addAllowedUpdateAttribute('gift');

    $writerConfig->addAllowedUpdateAttribute('status_call');
    $writerConfig->addAllowedUpdateAttribute('special_price');
    $writerConfig->addAllowedUpdateAttribute('better_price');
    $writerConfig->addAllowedUpdateAttribute('barcode');
    $writerConfig->addAllowedUpdateAttribute('name_site');
    $writerConfig->addAllowedUpdateAttribute('price_max');
    $writerConfig->addAllowedUpdateAttribute('price_min');
    $writerConfig->addAllowedUpdateAttribute('blog_post_id');
    $writerConfig->addAllowedUpdateAttribute('comment_amount');
    $writerConfig->addAllowedUpdateAttribute('video');
    $writerConfig->addAllowedUpdateAttribute('voter_amount');
    $writerConfig->addAllowedUpdateAttribute('mark_sum');
    $writerConfig->addAllowedUpdateAttribute('rating');
    $writerConfig->addAllowedUpdateAttribute('available_amount');
    $writerConfig->addAllowedUpdateAttribute('price_by_card');
    //$writerConfig->addAllowedUpdateAttribute('dump');
    $writerConfig->addAllowedUpdateAttribute('text_fast_view');
    $writerConfig->addAllowedUpdateAttribute('position_brand');
    $writerConfig->addAllowedUpdateAttribute('position_hit');
    $writerConfig->addAllowedUpdateAttribute('position_sale');
    $writerConfig->addAllowedUpdateAttribute('position_novelty');
    $writerConfig->addAllowedUpdateAttribute('model');

    return $writerConfig;
  }

  public function createReaderConfig()
  {
    $readerConfig = new CsvReaderConfig();
    $readerConfig->setPartSize(1000);
    $readerConfig->setCsvDelimiter(';');
    $readerConfig->setImportDirectory('f/import_csv');
    $readerConfig->setHeaderRowIndex(1);
    $readerConfig->setSkipTopRowAmount(1);

    return $readerConfig;
  }
}