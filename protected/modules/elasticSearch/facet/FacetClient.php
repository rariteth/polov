<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\facet;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\components\terms\TermBuilder;
use argilla\elasticSearch\common\ElasticClient;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\filter\components\FilterState;
use CHtml;
use DaoFacet;

class FacetClient extends ElasticClient
{
  /**
   * @var DaoFacet
   */
  private $daoFacet;

  public function __construct()
  {
    $this->daoFacet = new DaoFacet();
  }

  public function getAmounts($criteria, FilterState $state, $offset = 0, $size = 100000)
  {
    $facetList = $this->daoFacet->getParametersByAttributes(['visible' => 1]);
    $filterTypeList = CHtml::listData($facetList, 'parameter', 'filter_type');

    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().ElasticFactory::FACET_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $searchBuilder->buildSize($size);
    $searchBuilder->buildOffset($offset);
    $searchBuilder->buildQueryFromDbCriteria($criteria);
    $searchBuilder->buildSortingFromDbCriteria($criteria);

    $stateArray = $state->toArray();
    $searchBuilder->setTermBuilder(new TermBuilder($filterTypeList));
    $searchBuilder->buildPostFilter($stateArray);
    $searchBuilder->buildAggregations($stateArray, $facetList);

    $result = $this->getConnection()->search($searchBuilder->build());
    $amounts = $this->extractFacet($result, $filterTypeList);
    $productIdList = $this->extractIdList($result);

    return [$amounts, $productIdList, $result->getTotal()];
  }
}