<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.*');
/**
 * Class BFilterModel
 */
class BFilterModel extends FilterModel
{
  use BackendActiveRecordTrait;

  public function tableName()
  {
    return '{{filter}}';
  }

  public function rules()
  {
    return [
      ['description, source, destination', 'length', 'max' => 255],
      ['source_id, exclude', 'numerical'],
      ['query', 'safe']
    ];
  }
}