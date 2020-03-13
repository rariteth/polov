<?php
namespace  argilla\modules\menuAssignment\models;

use argilla\modules\assignment\models\DeleteAssignmentBehavior;
use BackendActiveRecordTrait;
use JsonFieldBehavior, Yii;

Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

/**
 * Class Menu
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property string $json_data
 * @mixin JsonFieldBehavior
 */
class Menu extends \SActiveRecord
{
  use BackendActiveRecordTrait;

  public $fieldStructure;

  public function tableName()
  {
    return '{{menu_assignment}}';
  }

  public function rules()
  {
    return [
      ['name, description, json_data', 'safe']
    ];
  }

  public function behaviors()
  {
    return array_merge(parent::behaviors(), [
      'deleteAssignmentBehavior' => DeleteAssignmentBehavior::class,
      'jsonFieldBehavior' => [
        'class' => \argilla\core\json\JsonFieldBehavior::class,
        'field' => 'json_data'
      ]
    ]);
  }

  public function attributeLabels()
  {
    return [
      'name' => 'Название',
      'description' => 'Описание',
      'json_data' => 'Меню'
    ];
  }
}