<?php

namespace argilla\elasticSearch\section;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\elasticSearch\search\SearchClient;

class SectionClient extends SearchClient
{
  protected $index = ElasticFactory::SECTION_INDEXER;

  protected $type = ElasticFactory::TYPE_ITEM;

  protected function doSearch($searchQuery, $offset = 0, $size = 100)
  {
    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().$this->index, $this->type);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQuery($searchQuery);

    $result = $this->getConnection()->search($searchBuilder->build());

    $resultList = [];

    foreach($result->getResults() as $item)
    {
      $resultList[] = [
        'id' => $item['id'],
        'name' => $item['name'],
        'model' => $item['model'],
        'score' => $item->getScore(),
      ];
    }

    return $resultList;
  }
}