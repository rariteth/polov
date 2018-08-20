<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FormFilesSaver
{
  /**
   * @param $model
   *
   * @throws CHttpException
   */
  public function saveFilesByModel($model)
  {
    if( Yii::app()->request->isPostRequest && $model instanceof FActiveFileRecord )
    {
      $attributes = is_array($model->formAttribute) ? $model->formAttribute : [$model->formAttribute];

      foreach($attributes as $attribute)
      {
        $files = CUploadedFile::getInstances($model, $attribute);

        if( $file = Arr::reset($files) )
          $this->saveFiles($model, Arr::reset($files), $attribute);
      }
    }
  }

  protected function saveFiles(FActiveFileRecord $model, CUploadedFile $file, $attribute)
  {
    $name = UploadHelper::createUniqueFileNameRandom($model->uploadPath, $file->name);
    $path = $model->uploadPath.$name;

    if( $file->saveAs($path) )
    {
      chmod($path, 0664);

      if( $model->fileModel === get_class($model) )
      {
        $fileModel = $model;
        $fileModel->{$attribute} = $name;
      }
      else
      {
        $fileModel = new $model->fileModel;
        $fileModel->name = $name;
        $fileModel->parent = $model->id;
        $fileModel->size = Yii::app()->format->formatSize($file->size);
      }

      if( !$fileModel->save() )
        throw new CHttpException(500, 'Can`t save uploaded file');
    }
    else
      throw new CHttpException(500, 'Can`t upload file');
  }
}