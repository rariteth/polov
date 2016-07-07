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
 * @property string $notice
 * @property integer $main
 * @property integer $visible
 *
 * @property integer $position
 * @property integer $filter_position
 */
class BProductCategory extends BProductStructure
{
  public function behaviors()
  {
    return array('uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img'));
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('visible, main', 'numerical', 'integerOnly' => true),
      array('position, filter_position', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('notice', 'safe'),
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
    return CMap::mergeArray(parent::attributeLabels(), array(
      'filter_position' => 'Сортировка в фильтрах',
    ));
  }
}