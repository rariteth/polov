<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.import.*');
Yii::import('frontend.extensions.argillaImport.components.config.AbstractImportConfig');
Yii::import('frontend.extensions.argillaImport.components.aggregator.config.*');
Yii::import('frontend.extensions.argillaImport.components.writer.ClearTable');
Yii::import('frontend.extensions.argillaImport.components.writer.config.*');

class TempTableImportConfig extends AbstractImportConfig
{
  public $clearAll = false;

  public function init()
  {
    parent::init();

    if( $this->clearAll )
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
        '{{product_offer_param}}',
        '{{product_offer}}',
        '{{warehouse}}',
        '{{remainder}}',
      );
      $clearTable->clear();
    }
  }

  public function createWriterConfig()
  {
    $writerConfig = new ProductWriterConfig();

    $writerConfig->setUniqueAttribute('sync_id');
    $writerConfig->setAssignmentStructure(
      array(
        'section_id' => 'partition_id',
        'type_id' => 'section_id',
        'collection_id' => 'type_id'
      )
    );

    $writerConfig->addAllowedUpdateAttribute('name');
    $writerConfig->addAllowedUpdateAttribute('articul');
    $writerConfig->addAllowedUpdateAttribute('name_1c');
    $writerConfig->addAllowedUpdateAttribute('model');
    //$writerConfig->addAllowedUpdateAttribute('name_site');
    $writerConfig->addAllowedUpdateAttribute('name_market');
    $writerConfig->addAllowedUpdateAttribute('name_full');

    //$writerConfig->addAllowedUpdateAttribute('novelty');
    //$writerConfig->addAllowedUpdateAttribute('hit');
    //$writerConfig->addAllowedUpdateAttribute('sale');
    //$writerConfig->addAllowedUpdateAttribute('action');
    //$writerConfig->addAllowedUpdateAttribute('gift');

    $offerWriterConfig = new ProductWriterConfig();
    $offerWriterConfig->addAllowedUpdateAttribute('name');
    $offerWriterConfig->addAllowedUpdateAttribute('articul');

    $writerConfig->setOfferWriterConfig($offerWriterConfig);

    return $writerConfig;
  }

  public function createAggregatorConfig()
  {
    $aggregatorConfig = new TempTableAggregatorConfig();
    $aggregatorConfig->setBufferSize(1000);

    $aggregatorConfig->addProductAttribute(new ConfigAttribute('name', 'name'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('name_full', 'fullName'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('articul', 'articul'));
    $aggregatorConfig->addProductAttribute(new ConfigAttributeWithProperties('url', 'id', ['url'])); // по названию);
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('notice', 'notice'));
    $aggregatorConfig->addProductAttribute(new ConfigAttributeWithProperties('visible', null, ['value' => 1]));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('sync_id', 'id'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('name_1c', 'name_1c'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('model', 'model'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('name_site', 'name_site'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('name_market', 'name_market'));

    $aggregatorConfig->addProductAttribute(new ConfigAttribute('novelty', 'novelty'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('hit', 'hit'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('sale', 'sale'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('action', 'action'));
    $aggregatorConfig->addProductAttribute(new ConfigAttribute('gift', 'gift'));
    //weight //unit //code

    $aggregatorConfig->addAssignmentAttribute(new ConfigAttribute('partition_id', 'level_0'));
    $aggregatorConfig->addAssignmentAttribute(new ConfigAttribute('section_id', 'level_1'));
    $aggregatorConfig->addAssignmentAttribute(new ConfigAttribute('type_id', 'level_2'));
    $aggregatorConfig->addAssignmentAttribute(new ConfigAttribute('collection_id', 'level_3'));
    $aggregatorConfig->addAssignmentAttribute(new ConfigAttribute('category_id', 'brand'));
    $aggregatorConfig->addAssignmentAttribute(new ConfigAttribute('year_id', 'year'));

    return $aggregatorConfig;
  }

  public function createReaderConfig()
  {
    $readerConfig = new TempTableReaderConfig();
    $readerConfig->setPartSize(1000);

    return $readerConfig;
  }
}