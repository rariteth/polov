<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BUserScoreController extends BController
{
  public $position = 20;

  public $name = 'Баллы';

  public $modelClass = 'BUserScore';

  public function actionUpdate($id)
  {
    throw new RuntimeException('Действие '.$this->getAction()->id.' запрещено в котроллере '.$this->id);
  }

  public function actionDelete($id)
  {
    throw new RuntimeException('Действие '.$this->getAction()->id.' запрещено в котроллере '.$this->id);
  }

  /**
   * @param BUserScore $model
   */
  protected function actionSave($model)
  {
    $model->setAttributes(Yii::app()->request->getParam(get_class($model)), false);

    // включает редирект на разводную
    $models = [$model];
    $this->performAjaxValidationForSeveralModels($models);

    if( Yii::app()->request->isPostRequest && $this->validateModels($models) )
    {
      $scoreManager = new \argilla\modules\score\components\ScoreManager();
      $scoreManager->correctByManager($model->user_id, $model->score, $model->description);
      $this->redirect($this->getBackUrl());
    }

    $this->render('_form', ['model' => $model]);
  }
}