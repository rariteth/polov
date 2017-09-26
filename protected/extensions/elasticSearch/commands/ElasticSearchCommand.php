<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\elasticSearch\ElasticSearchIndexer;
Yii::import('frontend.share.components.dao.DaoFacet');

class ElasticSearchCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $indexer = new ElasticSearchIndexer(1000);
    $this->logger->startTimer('index');

    $indexer->reindexFilter();

    $this->logger->log($this->logger->finishTimer('index'), 'Индексаци фачетов завершена');
  }

  public function actionIndexSimilar()
  {
    $indexer = new ElasticSearchIndexer(1000);
    $this->logger->startTimer('indexSimilar');

    $indexer->reindexSimilar();

    $this->logger->log($this->logger->finishTimer('indexSimilar'), 'Индексаци похожих продуктов завершена');
  }
}