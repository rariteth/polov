<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar\models;
use Yii, BackendActiveRecordTrait;

Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BSimilar extends Similar
{
  use BackendActiveRecordTrait;

  public function rules()
  {
    return [
      ['name, tab_name', 'length', 'max' => 255],
      ['position, for_operator_only', 'numerical'],
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'tab_name' => 'Название вкладки',
      'for_operator_only' => 'Показывать только оператору'
    ]);
  }
}