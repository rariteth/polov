<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use \argilla\core\file\FileUploadBehavior;

class FormFilesSaver
{
  /**
   * @var \argilla\core\image\ResizeManager
   */
  protected $resizeManager;

  public function __construct()
  {
    $this->resizeManager = new \argilla\core\image\ResizeManager();
  }

  /**
   * @param SActiveRecord|FileUploadBehavior $model
   *
   * @throws CException
   * @throws CHttpException
   */
  public function saveFilesByModel(SActiveRecord $model)
  {
    if( Yii::app()->request->isPostRequest && $model->asa('fileUploadBehavior') )
    {
      foreach($model->fileAttributes as $attribute)
      {
        $files = [];

        $file = CUploadedFile::getInstance($model, $attribute);
        if( !empty($file) )
          $files = [$file];

        if( empty($files) )
          $files = \CUploadedFile::getInstances($model, $attribute);

        if( is_array($files) )
        {
          foreach($files as $file)
            $this->saveFiles($model, $file, $attribute);
        }
      }
    }
  }

  /**
   * @param SActiveRecord|FileUploadBehavior|\argilla\core\file\FileResizeBehavior $model
   * @param CUploadedFile $file
   * @param $attribute
   *
   * @throws CException
   * @throws CHttpException
   */
  protected function saveFiles(SActiveRecord $model, CUploadedFile $file, $attribute)
  {
    $name = UploadHelper::createUniqueFileNameIncrement($model->uploadPath, $file->name);
    $path = $model->uploadPath.$name;

    if( $file->saveAs($path) )
    {
      chmod($path, 0664);

      if( $model->uploadModelClass === get_class($model) )
      {
        $fileModel = $model;
        $fileModel->{$attribute} = $name;
      }
      else
      {
        $fileModel = new $model->uploadModelClass;
        $fileModel->name = $name;
        $fileModel->parent = $model->id;
        $fileModel->size = Yii::app()->format->formatSize($file->size);
      }

      if( !$fileModel->save() )
        throw new CHttpException(500, 'Can`t save uploaded file');

      if( $fileModel->asa('fileResizeBehavior') )
        $fileModel->resize([$path]);
    }
    else
      throw new CHttpException(500, 'Can`t upload file');
  }

  /**
   * @param $image
   * @param $path
   *
   * @throws CException
   */
  protected function resize($image, $path)
  {
    $resizeRulesArray = Yii::app()->getModule('review')->getThumbsSettings();
    $this->resizeManager->createTemplateFromArray($resizeRulesArray['review']);
    $this->resizeManager->setOutputPath($path);
    $this->resizeManager->createCommandList([$image]);
    $this->resizeManager->make();
  }
}