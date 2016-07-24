<?php
/**
 *
 * @method static BProductVideo model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $parent
 * @property string $position
 * @property string $type
 * @property string $name
 * @property string $notice
 * @property string $video
 *
 */
class BProductVideo extends BActiveRecord
{
  public static function listTypes()
  {
    return [
      'small' => 'Маленький',
      'medium' => 'Средний',
      'large' => 'Большой',
    ];
  }
  public function rules()
  {
    return [
      ['parent, video', 'required'],
      ['position', 'numerical', 'integerOnly' => true],
      ['type', 'in', 'range' => array_keys(self::listTypes())],
      ['name', 'length', 'max' => 255],
    ];
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'type' => 'Размер',
      'video' => 'Код видео'
    ]);
  }

  public function relations()
  {
    return [
      'product' => [self::BELONGS_TO, 'BProduct', 'parent'],
    ];
  }

  public function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('parent', $this->parent);

    return $criteria;
  }
}