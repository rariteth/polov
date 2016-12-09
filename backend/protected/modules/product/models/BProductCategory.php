<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 *
 * @method static BProductCategory model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $url
 * @property string $name
 * @property string $img
 * @property string $img_popular
 * @property string $notice
 * @property integer $main
 * @property integer $popular
 * @property integer $warranty
 * @property integer $visible
 *
 * @property integer $position
 * @property integer $position_bikes
 * @property integer $position_equipment
 * @property integer $position_repair_parts
 * @property integer $position_accessories
 * @property integer $position_cardio
 */
class BProductCategory extends BProductStructure
{
  public function behaviors()
  {
    return array('uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img, img_popular'));
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('visible, main, popular, warranty', 'numerical', 'integerOnly' => true),
      array('position, position_bikes, position_equipment, position_repair_parts, position_accessories, position_cardio', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('notice', 'safe'),
    );
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.main', $this->main);
    $criteria->compare('t.name', $this->name, true);
    $criteria->compare('t.popular', $this->popular);

    return $criteria;
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'position_bikes' => 'Сортировка в велосипедах',
      'position_equipment' => 'Сортировка в экипировке',
      'position_repair_parts' => 'Сортировка в запчастях',
      'position_accessories' => 'Сортировка в аксессуарах',
      'position_cardio' => 'Сортировка в кардио',
      'main' => 'Популярный',
      'popular' => 'Популярный на развозной брендов',
      'img_popular' => 'Изображение на разводной брендов',
      'warranty' => 'Гарантия производителя',
    ));
  }
}