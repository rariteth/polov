<?php

namespace argilla\modules\quiz;

use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\components\terms\MustCondition;
use argilla\elasticSearch\common\ElasticFactory;
use Throwable;
use function foo\func;

class QuizService
{
  const EVENT_QUIZ_SAVE = 'quiz.save';

  public function getProductDataProvider(array  $condition, $limit): \CDataProvider
  {
    $productIdList = $this->getProductIdList($condition, $limit);
    if( empty($productIdList) )
      return new \CArrayDataProvider([]);

    return \ProductListFactory::getInstance()->createOrderedProductListByIdList($productIdList)->getDataProvider();
  }

  public function readConfig()
  {
    return file_get_contents(\GlobalConfig::instance()->rootPath.'/f/quiz/questions.json');
  }

  public function saveConfig($config)
  {
    file_put_contents(\GlobalConfig::instance()->rootPath.'/f/quiz/questions.json', $config);
  }

  public function getQuizJsonData()
  {
    $questions = json_decode($this->readConfig(), true);

    array_walk_recursive($questions, function (&$item, $key) {
      if( $key == "image" && !empty($item))
        $item = base64_encode(\ViewHelper::replace($item, []));
    });

    return json_encode([
      'questions' => $questions
    ]);
  }

  protected function getProductIdList(array $condition, $limit): array
  {
    $searchBuilder = new ElasticQueryBuilder(ESHelper::getIndexPrefix().ElasticFactory::FACET_INDEXER, ElasticFactory::TYPE_PRODUCT);
    $searchBuilder->buildSize($limit);
    $searchBuilder->buildOffset(0);

    $elasticQuery = new MustCondition();
    foreach($condition as $param => $variant)
    {
      $elasticQuery->addByEqualSing($param, $variant, '=');
    }
    $searchBuilder->buildQuery($elasticQuery);

    $query = $searchBuilder->build();
    $elastic = new \argilla\elasticSearch\facet\FacetClient();

    $productIdList = [];
    try
    {
      $result = $elastic->getConnection()->search($query);
      $productIdList = array_map(function ($item) {
        return $item->getId();
      }, $result->getResults());
    }
    catch(Throwable $throwable)
    {

    }

    return $productIdList;
  }
}