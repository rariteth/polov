<?php

namespace argilla\modules\review\controllers;

use argilla\modules\review\components\ReviewService;
use argilla\modules\review\models\Review;
use Yii;

class ReviewController extends \FController
{
  public function actionIndex()
  {
    $reviewService = new ReviewService();

    $data = [
      'reviewsDataProvider' => $reviewService->getDataProvider()
    ];

    $this->render('index', $data);
  }
  
  public function actionGetForm()
  {
    $reviewService = new ReviewService();
    
    $modelName = Yii::app()->request->getParam('model');
    $modelId = Yii::app()->request->getParam('modelId');
    
    $form = $reviewService->createFormByModelName($modelName, $modelId);
    $formContent = $form->renderAjax();
    
    echo $formContent;
  }
  
  public function actionSubmit()
  {
    if(!Yii::app()->request->isPostRequest)
      new \Http404Exception();
    
    $reviewService = new ReviewService();
    $form = $reviewService->createForm();

    if( Yii::app()->request->getPost(\CHtml::modelName(Review::class)) )
    {
      $form->ajaxValidation();
      $form->model->date_time = (new \DateTime)->format('Y-m-d H:i:s');
      $form->model->url = strtr(Yii::app()->request->getUrlReferrer(), [Yii::app()->request->getHostInfo() => '']);
      if( $form->save() )
      {
        $form->sendNotificationBackend();
        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной отправки формы отзыв', '<div class="m7">Данные успешно отправлены</div>', null)
        );
      }

      Yii::app()->end();
    }
  }
}