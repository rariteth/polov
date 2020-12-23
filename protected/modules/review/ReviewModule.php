<?php

namespace argilla\modules\review;

use argilla\modules\review\controllers\BReviewController;
use argilla\modules\review\controllers\ReviewController;

class ReviewModule extends \BModule
{
  public $defaultController = BReviewController::class;

  public $name = 'Отзывы';

  public $enabled = true;

  public $controllerNamespace = 'argilla\modules\review\controllers';

  public $frontendControllerMap = [
    'review' => ReviewController::class
  ];
}