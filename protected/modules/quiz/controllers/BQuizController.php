<?php

namespace argilla\modules\quiz\controllers;

use argilla\modules\quiz\models\BQuiz;
use argilla\modules\quiz\models\BQuizConfig;
use BController;
use Yii;

class BQuizController extends BController
{
  public $showInMenu = true;

  public $position = 500;

  public $name = 'Редактор';

  public $modelClass = BQuiz::class;

/*  public function actionIndex()
  {
    $model = new BQuizConfig();

    if($data = Yii::app()->request->getPost(\CHtml::modelName($model)))
    {
      $model->setAttributes($data);
      $model->validate(['config']);
      $this->performAjaxValidationForSeveralModels([$model]);
      if(!$model->getErrors())
        $model->saveData();
    }

    $this->render('index', [
      'model' => $model
    ]);
  }*/
}