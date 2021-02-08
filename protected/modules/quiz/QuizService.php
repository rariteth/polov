<?php

namespace argilla\modules\quiz;

use argilla\core\json\JsonField;
use argilla\elasticSearch\common\components\ElasticQueryBuilder;
use argilla\elasticSearch\common\components\ESHelper;
use argilla\elasticSearch\common\components\terms\MustCondition;
use argilla\elasticSearch\common\ElasticFactory;
use argilla\modules\quiz\models\Quiz;
use argilla\modules\quiz\models\QuizQuestion;
use Throwable;
use function foo\func;

class QuizService
{
  const EVENT_QUIZ_SAVE = 'quiz.save';

  public function getProductDataProvider(array $condition, $limit): \CDataProvider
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
    $questions = $this->getQuizQuestions();


    //$questions = json_decode($this->readConfig(), true);

    array_walk_recursive($questions, function (&$item, $key) {
      if( $key == "image" && !empty($item) )
        $item = base64_encode(\ViewHelper::replace($item, []));
    });

    return json_encode([
      'questions' => $questions
    ]);
  }

  protected function getQuizQuestions()
  {
    $quiz = Quiz::model()->findByAttributes(['active' => 1]);

    $criteria = new \CDbCriteria();
    $criteria->compare('quiz_id', $quiz->id);
    $criteria->order = 'IF(position = 0, 1, 0), position';

    $questions = QuizQuestion::model()->findAll($criteria);

    $idCounter = 1;
    $data = array_filter(array_map(function (QuizQuestion $question) use (&$idCounter) {
      if( empty($question->answers) )
        return null;

      $item = [
        "id" => $idCounter++,
        "type" => "radio",
        "question" => $question->text,
        "images" => false
      ];

      if( $question->filter_element )
        $item['parameter'] = $question->filter_element;

      if( $question->css_style )
        $item['cssClass'] = $question->css_style;

      $hasImage = false;
      $answerIdCounter = 1;
      $item["answers"] = array_map(function (JsonField $answer) use (&$answerIdCounter, &$hasImage) {

        $image = $answer->getImage('image');
        $answerItem = [
          "id" => $answerIdCounter++,
          "text" => $answer->text,
          "image" => $image ? "svg('".$image."')" : ""
        ];

        if( !$hasImage && $image )
          $hasImage = true;
       // $answerItem["image"] = "svg('/i/color-3.svg')";

        if( !empty($answer->filter_value) )
          $answerItem['variant'] = $answer->filter_value;

        return $answerItem;
      }, $question->answers);

      if( $hasImage )
        $item['images'] = true;

      return $item;
    }, $questions));

    return $data;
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