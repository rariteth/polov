<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\commands;

use argilla\modules\news\models\News;
use LoggingCommand, Exception;
use argilla\elasticSearch\common\ElasticFactory;
use ProductCategory;
use ProductPartition;
use ProductSection;
use Yii;

Yii::import('frontend.commands.components.LoggingCommand');

class ElasticSearchCommand extends LoggingCommand
{

  const EVENT_NEED_INDEX_PRODUCTS_FACET = 'products.facet.index';

  /**
   * @throws Exception
   */
  public function actionIndexFacet()
  {
    $index='index';
    if($this->logger->issetTimer($index)) $index='index2';
  
    $indexer = ElasticFactory::createIndexer(ElasticFactory::FACET_INDEXER);
    $this->logger->startTimer($index);
    $indexer->reindex();
    $this->logger->log('Индексаци фасетов завершена '. $this->logger->finishTimer($index));
  }

  /**
   * @throws Exception
   */
  public function actionIndexSimilar()
  {
    $indexer = ElasticFactory::createIndexer(ElasticFactory::SIMILAR_INDEXER);
    $this->logger->startTimer('indexSimilar');
    $indexer->reindex();
    $this->logger->log('Индексаци похожих продуктов завершена '.$this->logger->finishTimer('indexSimilar'));
  }

  /**
   * @throws Exception
   */
  public function actionIndexSearch()
  {
    $indexer = ElasticFactory::createIndexer(ElasticFactory::SEARCH_INDEXER);
    $this->logger->startTimer('indexSearch');
    $indexer->reindex();
    $this->logger->log('Индексаци продуктов для поиска завершена '.$this->logger->finishTimer('indexSearch'));
  }

  public function actionIndexSection()
  {
    Yii::import('frontend.models.product.ProductPartition');
    Yii::import('frontend.models.product.ProductSection');
    Yii::import('frontend.models.product.ProductCategory');

    $indexer = ElasticFactory::createIndexer(ElasticFactory::SECTION_INDEXER);
    $this->logger->startTimer('indexSection');
    $indexer->models = [
      ProductPartition::class => 'product_partition',
      ProductSection::class => 'product_section',
      ProductCategory::class => 'product_category',
      News::class => 'news',
    ];
    $indexer->modelFields = [
      News::class => [
        'id' => 'section_id',
        'parameter' => 'section_id',
        'field_type' => 'item',
        'data_type' => 'integer',
        'eval_code' => '',
        'empty_missing' => 0,
        'no_search' => true
      ],
    ];
    $indexer->reindex();

    $this->logger->log('Индексаци разделов и новостей для поиска завершена '.$this->logger->finishTimer('indexSection'));
  }
}