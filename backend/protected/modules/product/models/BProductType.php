<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductType model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $sync_id
 * @property integer $bitrix_id
 * @property integer $position
 * @property string  $url
 * @property string  $name
 * @property string  $notice
 * @property string $market_category
 * @property integer $visible
 * @property integer $icon_frame
 * @property ProductTypeMenu[] $typeMenu
 *
 * @mixin BTreeAssignmentBehavior
 */
class BProductType extends BProductStructure
{
  public function rules()
  {
    return array(
      array('url', 'unique'),
      array('url, name', 'required'),
      array('position, visible, icon_frame, bitrix_id', 'numerical', 'integerOnly' => true),
      array('url, name', 'length', 'max' => 255),
      array('notice, filter_notice, sync_id, market_category, show_collection_menu', 'safe'),
    );
  }

  public function behaviors()
  {
    return array(
      'tree' => array('class' => 'BTreeAssignmentBehavior', 'parentModel' => 'BProductSection'),
      'uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img,icon'),
    );
  }

  public function relations()
  {
    return [
      'typeMenu' => [self::HAS_MANY, 'ProductTypeMenu', 'type_id']
    ];
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'parent_id' => 'Раздел',
      'icon' => 'Иконка',
      'icon_frame' => 'Число кадров анимации иконки',
      'filter_notice' => 'Подсказка для фильтра',
      'bitrix_id' => 'id 1С-Битрикс',
      'sync_id' => 'id для синхр.',
      'market_category' => 'Категория в ЯМаркет',
      'typeMenu' => 'Меню (на разводных тип)',
      'show_collection_menu' => 'Меню коллекций'
    ));
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.name', $this->name, true);

    return $criteria;
  }
}