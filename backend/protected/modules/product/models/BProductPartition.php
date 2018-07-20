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
 * @property string $content
 * @property integer $visible
 * @property integer $is_export_yandex
 * @propety string $market_category
 *
 * @property BProductAssignment[] $productAssignments
 */
class BProductPartition extends BProductStructure
{
  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('position, visible, is_export_yandex', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('name, notice, content, market_category', 'safe'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'parentId' => 'Основной раздел',
      'is_export_yandex' => 'Выгрузка на ЯндексМаркет',
      'market_category' => 'Категория на ЯндексМаркет',
    ));
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.is_export_yandex', $this->is_export_yandex);
    $criteria->compare('t.name', $this->name, true);

    return $criteria;
  }
}