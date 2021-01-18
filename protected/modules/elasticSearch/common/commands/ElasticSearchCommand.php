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

class ElasticSearchCommand extends LoggingCommand
{
  /**
   * @throws Exception
   */
  public function actionIndexFacet()
  {
    $indexer = ElasticFactory::createIndexer(ElasticFactory::FACET_INDEXER);
    $this->logger->startTimer('index');
    $indexer->reindex();
    $this->logger->log($this->logger->finishTimer('index'), 'Индексаци фасетов завершена');
  }

  /**
   * @throws Exception
   */
  public function actionIndexSimilar()
  {
    $indexer = ElasticFactory::createIndexer(ElasticFactory::SIMILAR_INDEXER);
    $this->logger->startTimer('indexSimilar');
    $indexer->reindex();
    $this->logger->log($this->logger->finishTimer('indexSimilar'), 'Индексаци похожих продуктов завершена');
  }

  /**
   * @throws Exception
   */
  public function actionIndexSearch()
  {
    $indexer = ElasticFactory::createIndexer(ElasticFactory::SEARCH_INDEXER);
    $this->logger->startTimer('indexSearch');
    $indexer->reindex();
    $this->logger->log($this->logger->finishTimer('indexSearch'), 'Индексаци поиска завершена');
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

    $this->logger->log($this->logger->finishTimer('indexSection'), 'Индексаци разделов и новостей завершена');
  }
}