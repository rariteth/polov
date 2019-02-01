<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static FacetGroup model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $name
 * @property integer $group
 * @property integer $visible
 */
class FacetGroup extends SActiveRecord
{
  public function tableName()
  {
    return '{{faceted_group}}';
  }

  public function rules()
  {
    return array(
      array('id, name, group', 'required'),
      array('id, group, visible', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 255),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Название',
      'group' => 'Группа',
      'visible' => 'Вид',
    ));
  }
}