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
 * @property array $cities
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
	private $cityBool = false;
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
      array('name, notice, minimal_price, delivery, name_xml_advert, cities', 'safe'),
    );
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('t.visible', $this->visible);
    $criteria->compare('t.name', $this->name, true);
	$criteria->compare('cities', $this->cities);

    return $criteria;
  }

  public function attributeLabels()
  {
	  if(!$this->cityBool)
	  {
		  $cities = [];

		  foreach ($this->cities as $city) {
			  $cities[] = $city->city;
		  }
		  $this->cities = $cities;
		  $this->cityBool = true;
	  }
    return array_merge(parent::attributeLabels(), [
      'minimal_price' => 'Мин. цена',
      'delivery' => 'Доставка',
      'name_xml_advert' => 'Раздел в Y-XML объявления',
      'cities' => 'Привязка к городам',
    ]);
  }

	public function relations()
	{
		return array(
			'cities' => array(self::HAS_MANY, 'BProductCategoryCity', 'section'),
		);
	}

	protected function beforeSave()
	{
		$productCategoryCityModel = new BProductCategoryCity();
		$productCategoryCityModel->deleteAllByAttributes(['section' => $this->getAttribute('id')]);
		foreach ($this->cities as $city) {
			if(!$city)
				continue;
			$test = new BProductCategoryCity();
			$test->section = $this->getAttribute('id');
			$test->city = $city;
			$test->save();
		}
		return parent::beforeSave();
	}
}