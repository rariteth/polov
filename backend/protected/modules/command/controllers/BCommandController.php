<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandController extends BController
{
  public $name = 'Отложенные операции';

  public $position = 100500;

  public $modelClass = 'BCommand';

  public function actionRun($id)
  {
    $command = BCommand::model()->findByPk($id);

    if(!$command)
      throw new CHttpException(404);

    if($command->isSuccess())
    {
      echo CJSON::encode([
        'status' => $command::STATUS_SUCCESS,
        'message' => 'Выполнено',
        'fileurl' => $command->file->getFileUrl()
      ]);
      Yii::app()->end();
    }

    if($command->isError())
    {
      echo CJSON::encode(['status' => $command::STATUS_ERROR, 'message' => 'Ошибка']);
      Yii::app()->end();
    }

    if($command->isProcess())
    {
      echo CJSON::encode(['status' => $command::STATUS_PROCESS, 'message' => 'Выполняется']);
      Yii::app()->end();
    }

    if($command->isReady())
    {
      echo CJSON::encode(['status' => $command::STATUS_PROCESS, 'message' => 'Выполняется']);
      Yii::app()->session->close();
      fastcgi_finish_request();

      $command->run();
    }
  }

  public function actionExport()
  {
    $model = new BCommand();

    $post = Yii::app()->request->getParam('BCommand', []);

    $model->setAttributes(array_merge($post, [
      'name' => date('Ymd_His') . ' Экспорт',
    ]));

    if(isset($post['parameters']))
    {
      $model->parameters = $post['parameters'];
    }

    $this->actionSave($model);
  }
}