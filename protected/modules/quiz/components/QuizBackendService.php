<?php

namespace argilla\modules\quiz\components;

use argilla\modules\quiz\models\BQuizQuestion;
use Arr;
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

  protected function createArrayDataProvider($dataProvider)
  {
    $data = [];
    $variants = $this->getQuizFilterVariants($dataProvider);
    foreach($dataProvider->getData() as $item)
    {
      $data[] = $item;

      foreach($item->getAnswers() as $answer)
      {
        if($item->filter_element)
        {
          if($variantList = Arr::get($variants, $item->id))
          {
            $answer->filter_value = Arr::get($variantList, $answer->filter_value, $answer->filter_value);
          }
        }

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

  public function getQuizFilterVariants($dataProvider)
  {
    $list = CHtml::listData($dataProvider->getData(), 'id', 'filter_element');
    $filterElement = Arr::indexBy(\BFacetParameter::model()->findAllByAttributes(['parameter' => $list]), 'parameter');

    $criteria = new \CDbCriteria();
    $criteria->addInCondition('param_id', $list);

    $parameterVariants = array_map(function ($variantList) {
      return CHtml::listData($variantList, 'id', 'name');
    }, Arr::indexBy(\BProductParamVariant::model()->findAll($criteria), 'param_id', Arr::ALWAYS_ARRAY_INDEX_TYPE));

    $resultList = [];
    foreach($list as $questionId => $filterElementParamId)
    {
      if( isset($filterElement[$filterElementParamId]) && $filterElement[$filterElementParamId]->use_custom_items )
        $resultList[$questionId] = CHtml::listData($filterElement[$filterElementParamId]->data, 'id', 'name');
      else
      {
        $resultList[$questionId] = Arr::get($parameterVariants, $filterElementParamId);
      }
    }

    return $resultList;
  }
}