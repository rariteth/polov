<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.contact.models
 * @method static BContact model(string $class = __CLASS__)
 * @property integer $id
 * @property integer $parent
 * @property integer $position
 * @property string $name
 * @property string $sysname
 * @property string $url
 * @property string $address
 * @property string $work_time
 * @property integer $coordinates
 * @property string $notice
 * @property string $parking
 * @property string $img
 * @property string $img_big
 * @property string $map
 * @property string $mobile_map
 * @property integer $visible
 * @property BContactGroup[] $contactGroups
 */
class BContact extends BActiveRecord
{
  /**
   * @return array
   */
  public function behaviors()
  {
    return [
      'uploadBehavior' => ['class' => 'UploadBehavior', 'validAttributes' => 'img, img_big, contact_image'],
      'childrenBehavior' => ['class' => 'backend.modules.contact.models.behaviors.BContactChildrenBehavior']
    ];
  }

  /**
   * @return array
   */
  public function rules()
  {
    return array(
      array('name', 'required'),
      array('position, visible, parent', 'numerical', 'integerOnly' => true),
      array('url, name, coordinates', 'length', 'max' => 255),
      array('work_time', 'length', 'max' => 512),
      array('notice, map, mobile_map, address, parking', 'length', 'max' => 65535),
      array('name, sysname, url, address, notice, map', 'safe'),

      array('name, sysname, url, visible', 'safe', 'on' => 'search'),
    );
  }

  /**
   * @return array
   */
  public function relations()
  {
    return array(
      'contactGroups' => array(self::HAS_MANY, 'BContactGroup', 'contact_id'),
      'textblocks' => array(self::HAS_MANY, 'BContactTextBlock', 'contact_id', 'order' => 'j.position ASC', 'alias' => 'j'),
    );
  }

  /**
   * @return array
   */
  public function attributeLabels()
  {
    $labels = array(
      'parent' => 'Родительский раздел',
      'address' => 'Адрес',
      'notice' => 'Примечание',
      'img' => 'Карта (уменьшенная)',
      'img_big' => 'Карта (увеличенная)',
      'map' => 'Карта (код)',
      'mobile_map' => 'Карта для мобильного (код)',
      'contact_image' => 'Фото',
      'coordinates' => 'Координаты',
      'work_time' => 'Время работы',
      'parking' => 'О парковке'
    );

    return CMap::mergeArray(parent::attributeLabels(), $labels);
  }

  public function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('name', $this->name, true);
    $criteria->compare('sysname', $this->sysname, true);
    $criteria->compare('url', $this->url, true);
    $criteria->compare('visible', $this->visible);

    return $criteria;
  }
}