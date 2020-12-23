<?php

namespace argilla\modules\review\controllers;

use argilla\modules\review\models\Review;

class ReviewController extends \FController
{
  public function actionIndex()
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('visible', 1);
    $criteria->order = 'date_time DESC';

    $reviewsDataProvider = new \FActiveDataProvider(Review::class, ['criteria' => $criteria]);

    $data = [
      'reviewsDataProvider' => $reviewsDataProvider
    ];

    $this->render('index', $data);
  }
}