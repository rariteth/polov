<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\elasticSearch\components\ElasticSearchIndexer;

class ElasticSearchCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $indexer = new ElasticSearchIndexer(1000);
    $this->logger->startTimer('index');
    $indexer->indexProducts();

    $this->logger->log($this->logger->finishTimer('index'), 'Индексаци завершена');
  }

  public function actionTest()
  {
    $indexer = new ElasticSearchIndexer(1000);
    $this->logger->startTimer('index');
    $indexer->testIndex();

    $this->logger->log($this->logger->finishTimer('index'), 'Индексаци завершена');
  }
}