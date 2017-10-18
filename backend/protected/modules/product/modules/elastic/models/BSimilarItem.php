<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BSimilarItem extends SimilarItem
{
  use BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['parent, parameter, field_type, data_type, condition_type', 'required'],
      ['name, value', 'length', 'max' => 255],
      ['boost, visible', 'numerical'],
      ['data_type', 'default', 'value' => 'integer']
    ];
  }

  public function defaultScope()
  {
    return [
      'order' => 'IF(condition_type="should", 1, 0), boost DESC'
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'value' => 'Значение'
    ]);
  }

  protected function getSearchParams()
  {
    return ['pagination' => false];
  }
}