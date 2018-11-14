<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\search\models;

use Yii, BackendActiveRecordTrait;

Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BElasticSearch extends ElasticSearch
{
  use BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['parameter, field_type', 'required'],
      ['name', 'length', 'max' => 255],
      ['boost, visible', 'numerical']
    ];
  }

  public function defaultScope()
  {
    return [
      'order' => 'boost DESC'
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'value' => 'Значение'
    ]);
  }

  public function tableName()
  {
    return '{{search}}';
  }
}