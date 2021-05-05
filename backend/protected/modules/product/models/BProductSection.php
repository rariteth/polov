<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductSection model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $img
 * @property string $notice
 * @property string $minimal_price
 * @property integer $visible
 * @property string $delivery
 *
 * @property BProductAssignment[] $productAssignments
 *
 * @mixin BTreeAssignmentBehavior
 */
class BProductSection extends BProductStructure
{
  public function behaviors()
  {
    return array(
      'uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img')
    );
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('name, notice, minimal_price, delivery, name_xml_advert', 'safe'),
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
    return array_merge(parent::attributeLabels(), [
      'minimal_price' => 'Мин. цена',
      'delivery' => 'Доставка',
      'name_xml_advert' => 'Раздел в Y-XML объявления',
    ]);
  }
}