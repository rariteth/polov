<?php

class BlogModule extends BModule
{
  public $defaultController = 'BBlogPost';

  public $name = 'Блог';

  public $position = 50;

  public function getThumbsSettings()
  {
    return [
      'blogPost' => [
        'origin' => [4500, 4500],
        'big' => [1928, 1215],
        'pre' => [518, 328],
      ],
    ];
  }

  public function getUploadPath()
  {
    $path = parent::getUploadPath();
    return $path . mb_strtolower(Yii::app()->controller->getId()) . '/';
  }

  public function getUploadUrl()
  {
    $path = parent::getUploadUrl();
    return $path . mb_strtolower(Yii::app()->controller->getId()) . '/';
  }
}