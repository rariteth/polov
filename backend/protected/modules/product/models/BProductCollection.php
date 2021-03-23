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
 * @property integer $position
 * @property string $name
 * @property string $price
 * @property string $url
 * @property string $img
 * @property string $notice
 * @property integer $visible
 * @property integer $xml_exclude
 *
 * @mixin BTreeAssignmentBehavior
 */
class BProductCollection extends BProductStructure
{
/*  public function behaviors()
  {
    return [
      'uploadBehavior' => [
        'class' => 'UploadBehavior',
        'validAttributes' => 'product_collection_img'
      ],
    ];
  }*/

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible, xml_exclude', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('name, notice', 'safe'),
    );
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.name', $this->name, true);

    return $criteria;
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), ['xml_exclude' => 'Не выгружать в маркет']);
  }
}