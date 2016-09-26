<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductCollection model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $sync_id
 * @property integer $bitrix_id
 * @property integer $position
 * @property string $name
 * @property string $url
 * @property string $img
 * @property string $notice
 * @property string $market_category
 * @property integer $visible
 *
 * @mixin BTreeAssignmentBehavior
 */
class BProductCollection extends BProductStructure
{
  public function behaviors()
  {
    return array(
      'uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img'),
      'tree' => array('class' => 'BTreeAssignmentBehavior', 'parentModel' => 'BProductType'),
    );
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible, bitrix_id', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('name, notice, sync_id, market_category', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'parent_id' => 'Тип',
      'bitrix_id' => 'id 1С-Битрикс',
      'sync_id' => 'id для синхр.',
      'market_category' => 'Категория в ЯМаркет',
    ));
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.name', $this->name, true);

    return $criteria;
  }
}