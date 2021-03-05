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
 * @property string $country
 *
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
      array('visible, main, popular', 'numerical', 'integerOnly' => true),
      array('position', 'numerical', 'integerOnly' => true),
      array('url, country', 'length', 'max' => 255),
      array('notice, content', 'safe'),
      array('free_delivery', 'numerical', 'integerOnly' => true),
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
      'img_popular' => 'Изображение на разводной брендов',
      'warranty' => 'Гарантия производителя',
      'country' => 'Страна',
      'popular' => 'Выводить в популярных',
      'free_delivery' => 'Бесплатная доставка',
      'content' => 'Дополнительный текст'
    ));
  }
}