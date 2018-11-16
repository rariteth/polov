<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\common\commands;

use LoggingCommand, Exception;
use argilla\elasticSearch\common\ElasticFactory;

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
    $this->logger->log($this->logger->finishTimer('index'), 'Индексаци фачетов завершена');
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
}