<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.SActiveRecord');
/**
 * Class ProductVolume
 *
 * @method static ProductVolume model(string $class = __CLASS__)
 *
 * @property string $id
 * @property integer $position
 * @property string $name
 */
class ProductVolume extends SActiveRecord
{
  public function rules()
  {
    return array(
      array('name', 'required'),
      array('position', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 255),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'position' => 'Position',
      'name' => 'Name',
    ));
  }
}