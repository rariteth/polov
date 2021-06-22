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
    
    if( $model )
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
    
    if( $model )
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
    $modelName = null;
    $modelId = null;
    
    if($model)
    {
      $modelName = get_class($model);
      $modelId = $model->primaryKey;
    }
    
    return $this->createFormByModelName($modelName, $modelId);
  }
  
  public function createFormByModelName($modelName = null, $modelId = null): \FForm
  {
    $submitUrl = Yii::app()->createUrl('review/submit');
    
    $review = new Review();
    $review->validation = PositiveNegativeRatingValidation::class;
  
    $form = new \FForm('frontend.modules.review.views.forms.ReviewForm', $review);
    $form->action = $submitUrl;
    
    if( $modelName )
    {
      $form->elements['model']->value = $modelName;
      $form->elements['model_id']->value = $modelId;
    }
    
    return $form;
  }
  
  public function createFromGetUrl($model): string
  {
    $params = [
      'model' => get_class($model),
      'modelId' => $model->primaryKey,
    ];
    
    return Yii::app()->createUrl('review/getForm', $params);
  }
  
  public function createFromPostUrl(): string
  {
    //$this->renderFormScrip();
    return Yii::app()->createUrl('review/getForm');
  }
  
}