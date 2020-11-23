<?php

namespace argilla\modules\subscribe\controllers;

use argilla\modules\subscribe\components\SubscribeService;
use argilla\modules\subscribe\models\Subscribe;
use Yii;

class SubscribeController extends \FController
{
  public function actionSubscribe()
  {
    if(!Yii::app()->request->isPostRequest)
      throw new \Http404Exception();

    $form = new \FForm('frontend.modules.subscribe.forms.SubscribeForm', Subscribe::model());
    $form->action = Yii::app()->createUrl('subscribe/subscribe');
    $form->ajaxValidation();
    if($form->process())
    {
      if($email = Yii::app()->request->getPost(\CHtml::modelName(Subscribe::class), ['email' => null])['email'])
      {
        $service = new SubscribeService();
        $service->subscribe($email);

        $form->responseSuccess(
          $this->owner->textBlockRegister('Текст успешной подписки на рассылку', '<div class="subscribe-success">Поздравляем! Вы успешно подписались на рассылку!</div>', null)
        );
      }
    }
  }
}