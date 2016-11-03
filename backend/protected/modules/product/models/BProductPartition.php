<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductPartition model(string $class = __CLASS__)
 *
 * @property string $id
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $img
 * @property string $notice
 * @property string $text_delivery_card
 * @property string $text_delivery_list
 * @property string $features
 * @property integer $visible
 *
 * @property BProductAssignment[] $productAssignments
 */
class BProductPartition extends BProductStructure
{
  const SERVICE_ID = 6;

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('name, notice, text_delivery_card, text_delivery_list, features', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'parent_id' => 'Основной раздел',
      'text_delivery_card' => 'Текст доставки в карточке',
      'text_delivery_list' => 'Текст доставки на разводных',
      'features' => 'Преимущества в карточке',
    ));
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.name', $this->name, true);

    return $criteria;
  }
}