<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\ElasticClient;
use argilla\elasticSearch\common\ElasticFactory;

class SimilarClient extends ElasticClient
{
  public function getSimilar($query)
  {
    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().ElasticFactory::FACET_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $searchBuilder->buildSize(30);
    $searchBuilder->buildQuery($query);

    $result = $this->getConnection()->search($searchBuilder->build());
    $productIdList = $this->extractIdList($result);

    return $productIdList;
  }
}