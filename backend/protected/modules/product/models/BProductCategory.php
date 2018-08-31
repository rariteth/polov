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
 * @property string $content
 * @property string $brag
 * @property integer $main
 * @property integer $popular
 * @property integer $warranty
 * @property integer $visible
 * @property integer $is_export_yandex
 * @property integer Sshow_cheaper
 *
 * @property integer $position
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
      array('visible, main, popular, is_export_yandex, show_cheaper', 'numerical', 'integerOnly' => true),
      array('position', 'numerical', 'integerOnly' => true),
      array('url', 'length', 'max' => 255),
      array('notice, content, brag', 'safe'),
    );
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $t = $this->tableAlias;

    $criteria->compare('t.name', $this->name, true);
    $criteria->compare('t.url', $this->url, true);

    $boolFields = ['visible', 'main', 'popular', 'is_export_yandex', 'show_cheaper'];

    foreach ($boolFields as $field)
    {
      if ((int) $this->$field)
        $criteria->compare("{$t}.{$field}", $this->$field);
      elseif ('0' === (string) $this->$field)
        $criteria->addCondition("({$t}.{$field} = 0 OR {$t}.{$field} IS NULL)");
    }

    if ($b = $this->asa('facetAliasBehavior'))
    {
        /** @var FacetAliasBehavior $b */
        $b->getSearchCriteria($criteria);
    }

    return $criteria;
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'img_popular' => 'Изображение на разводной брендов',
      'warranty' => 'Гарантия производителя',
      'country' => 'Страна',
      'popular' => 'Выводить в популярных',
      'brag' => 'Преимущества',
      'is_export_yandex' => 'Выгрузка на ЯндексМаркет',
      'show_cheaper' => 'Показать форму "Купить дешевле"',
    ));
  }
}