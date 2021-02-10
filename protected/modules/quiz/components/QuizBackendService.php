<?php

namespace argilla\modules\quiz\components;

use argilla\modules\quiz\models\BQuizQuestion;
use CHtml;

class QuizBackendService
{
  public function getQuestionsWithAnswersDataProvider($quizId): \CDataProvider
  {
    $dataProvider = BQuizQuestion::model()->search();
    $dataProvider->pagination = false;
    $dataProvider->criteria->order = 'IF(position=0, 1, 0), position ASC, id';
    $dataProvider->criteria->compare('quiz_id', $quizId) ;

    return $this->createArrayDataProvider($dataProvider);
  }

  protected function createArrayDataProvider($dataProvier)
  {
    $data = [];
    foreach($dataProvier->getData() as $item)
    {
      $data[] = $item;

      foreach($item->getAnswers() as $answer)
      {
        $data[] = $answer;
      };
    }

    return new \CArrayDataProvider($data, ['pagination' => false]);
  }

  public function getFilterElements()
  {
    $criteria = new \CDbCriteria();
    $criteria->addCondition('visible = 1');
    $criteria->compare('field_type', 'parameter');

    $elements = \BFacetParameter::model($criteria)->findAll($criteria);

    uasort($elements, \SortingHelper::sortByName());

    return $elements;
  }

  public function getFilterElementsIdList($default = ['' => 'Не задан'])
  {
    $list = \Arr::mergeAssoc($default, CHtml::listData((new QuizBackendService)->getFilterElements(), 'parameter', function ($data) {
      return $data->name;
    }));

    return $list;
  }

  public function getFilterVariantsIdList($filterElementId)
  {
    if( empty($filterElementId) )
      return [];

    $filterElement = \BFacetParameter::model()->findByAttributes(['parameter' => $filterElementId]);
    if( $filterElement->use_custom_items )
      return CHtml::listData($filterElement->data, 'id', 'name');

    $criteria = new \CDbCriteria();
    $criteria->order = 'name';
    if( $filterElementId )
      $criteria->compare('param_id', $filterElementId);

    return CHtml::listData(\BProductParamVariant::model()->findAll($criteria), 'id', 'name');
  }
}