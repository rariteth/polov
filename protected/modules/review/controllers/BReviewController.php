<?php

namespace argilla\modules\review\controllers;

use argilla\modules\review\models\BReview;

class BReviewController extends \BController
{
  public $name = 'Отзывы';

  public $enabled = true;

  public $modelClass = BReview::class;
}