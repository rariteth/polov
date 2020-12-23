<?php

namespace argilla\modules\review\components;

use argilla\modules\review\models\Review;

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
}