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
    $indexer = new ElasticSearchIndexer(500);
    $indexer->indexProducts();
  }
}