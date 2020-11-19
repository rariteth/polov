<?php

namespace argilla\modules\project\models;

class BProject extends Project
{
  use \BackendActiveRecordTrait;

  public function behaviors()
  {
    return [
      'dateFormatBehavior' => [
        'class' => 'DateFormatBehavior',
        'attribute' => 'date',
        'defaultNow' => true
      ],
      'uploadBehavior' => array(
        'class' => 'UploadBehavior',
        'validAttributes' => 'project_img'
      ),
    ];
  }

  public function rules()
  {
    return [
      ['name,url', 'required'],
      ['description, date, position, content, visible', 'safe']
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'description' => 'Краткое описание',
      'project_img' => 'Фотографии'
    ]);
  }

  public function getImageTypes()
  {
    return array(
      'main' => 'Основное',
      'gallery' => 'Галерея',
    );
  }
}