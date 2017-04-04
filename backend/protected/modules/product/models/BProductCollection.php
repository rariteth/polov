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
 * @property integer $position
 * @property string $name
 * @property string $price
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
    return [
      'uploadBehavior' => [
        'class' => 'UploadBehavior',
        'validAttributes' => 'product_collection_img'
      ],
    ];
  }

  public function getImageTypes()
  {
    return [
      'main' => 'Основное',
      'gallery' => 'Галерея',
    ];
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('name, notice, sync_id, market_category', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'parentId' => 'Тип',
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