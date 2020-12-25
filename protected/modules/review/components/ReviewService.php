<?php

namespace argilla\modules\review\components;

use argilla\modules\review\models\Review;
use argilla\modules\review\models\validation\PositiveNegativeRatingValidation;
use Yii;

class ReviewService
{
  public function getLastReview($limit): array
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->order = 'date_time DESC';
    $criteria->limit = $limit;

    return Review::model()->findAll($criteria);
  }

  public function getTotalRating($model = null)
  {
    $command = \Yii::app()->db->createCommand()
    ->select('AVG(rating) AS rating_average')
    ->from(Review::table())
    ->where('visible=:visible', [
      ':visible' => 1
    ]);

    if($model)
    {
      $command->where($command->getWhere().' AND model=:model AND model_id=:model_id', [
        'model' => get_class($model),
        'model_id' => $model->primaryKey
      ]);
    }

    return round(\Arr::get($command->queryRow(), 'rating_average', 0), 1);
  }

  public function getDataProvider($model = null): \FActiveDataProvider
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->order = 'date_time DESC';

    if($model)
    {
      $criteria->addColumnCondition([
        'model' => get_class($model),
        'model_id' => $model->primaryKey
      ]);
    }

    $reviewsDataProvider = new \FActiveDataProvider(Review::class, ['criteria' => $criteria]);

    return $reviewsDataProvider;
  }

  public function createForm($model = null): \FForm
  {
    $submitUrl = Yii::app()->createUrl('review/submit');

    $review = new Review();
    $review->validation = PositiveNegativeRatingValidation::class;



    $form = new \FForm('frontend.modules.review.views.forms.ReviewForm', $review);
    $form->action = $submitUrl;
/*    $form->elements['model']['value'] = 'asdf';
    $form->elements['model_id']['value'] = 2;
    //$form->elements['model_id'] = 2*/

    if($model)
    {
      //$review->model = get_class($model);
      //$review->model_id = $model->primaryKey;
      $form->elements['model']->value = get_class($model);
      $form->elements['model_id']->value = $model->primaryKey;
    }

    return $form;
  }
}