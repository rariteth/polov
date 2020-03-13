<?php

namespace argilla\modules\assignment\models;

use BackendActiveRecordTrait;
use Yii, SActiveRecord;

Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

/**
 * Class Assignment
 * @method static Assignment model(string $class = __CLASS__)
 *
 * @property integer $primary_key
 * @property string $model
 */
class Assignment extends SActiveRecord
{
  use BackendActiveRecordTrait;

  public function tableName()
  {
    return '{{assignment}}';
  }

  public function findByModel(SActiveRecord $model)
  {
    return $this->findByAttributes($this->extractAttributes($model));
  }

  public function setModel(SActiveRecord $model)
  {
    $this->model = $this->formatModelName($model);
    $this->primary_key = $model->primaryKey;
  }

  public function deleteByModel(SActiveRecord $model)
  {
    $this->deleteAllByAttributes($this->extractAttributes($model));
  }

  private function extractAttributes(SActiveRecord $model)
  {
    return [
      'model' => $this->formatModelName($model),
      'primary_key' => $model->primaryKey
    ];
  }

  private function formatModelName(SActiveRecord $model)
  {
    return mb_strtolower(get_class($model));
  }
}