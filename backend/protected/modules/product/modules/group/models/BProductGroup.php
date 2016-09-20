<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * Пример подключения
 * ...
 * array(
 *  'name' => 'BProductGroup',
 *  'header' => 'Группы товаров',
 *  'class' => 'BPopupColumn',
 *  'iframeAction' => '/productGroup/productGroup/index',
 * ),
 * ...
 *
 * @method static BProductGroup model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property integer $partition_id
 * @property integer $section_id
 * @property string $name
 */
class BProductGroup extends BActiveRecord implements IHasFrontendModel
{
  public function rules()
  {
    return array(
      array('name', 'required'),
      array('position, partition_id, section_id', 'numerical', 'integerOnly' => true),
      array('alt_name', 'length', 'max' => 255),
    );
  }

  public function relations()
  {
    return array(
      'partition' => array(self::BELONGS_TO, 'BProductPartition', 'partition_id'),
      'section' => array(self::BELONGS_TO, 'BProductSection', 'section_id'),
    );
  }

  public function getFrontendModelName()
  {
    return 'ProductGroup';
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'partition_id' => 'Основной раздел',
      'alt_name' => 'Альтернативное название',
    ));
  }

  /**
   * @return array
   */
  public function getAssociations()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('src', 'BProductGroup');
    $criteria->compare('src_id', $this->id);
    $criteria->compare('dst', 'BProduct');
    $criteria->order = 'IF(t.position=0, 1, 0), t.position ASC';

    return BAssociation::model()->with('product')->findAll($criteria);
  }
}