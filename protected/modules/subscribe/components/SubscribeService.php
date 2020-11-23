<?php

namespace argilla\modules\subscribe\components;

use argilla\modules\subscribe\models\Subscribe;

class SubscribeService
{
  public function subscribe($email)
  {
    $email = mb_strtolower(trim($email));
    $model = Subscribe::model()->findByAttributes(['email' => $email]);
    if( $model )
    {
      if($model->unsubscribed )
      {
        $model->unsubscribed = 0;
        $model->save(false);
      }
    }
    else
    {
      $newModel = new Subscribe;
      $newModel->setAttributes(['email' => $email], false);
      $newModel->save(false);
    }
  }
}