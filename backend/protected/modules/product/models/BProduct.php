<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 */

Yii::import('backend.modules.product.models.behaviors.*');
Yii::import('share.components.dao.DaoParameter');
Yii::import('backend.components.db.BActiveRecord');

/**
 * @method static BProduct model(string $class = __CLASS__)
 * @property string $id
 * @property integer $parent
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $alt_name
 * @property string $articul
 * @property string $price
 * @property string $price_old
 * @property string $notice
 * @property string $content
 * @property integer $visible
 * @property integer $spec
 * @property integer $novelty
 * @property integer $discount
 * @property integer $main
 * @property integer $dump
 * @property integer $archive
 * @property integer $xml
 * @property integer $xml_advert
 * @property integer $xml_google
 * @property integer $sale
 * @property integer $free_delivery
 * @property integer $section_id
 * @property integer $type_id
 * @property integer $category_id
 * @property integer $collection_id
 * @property string $sync_id
 * @property integer $recommendable
 * @property array $cities
 * @property integer $unit_in_pack
 * @property float $value_in_pack
 * @property integer $min_order_count
 * @property string $expense_on_unit
 * @property BProductAssignment $assignment
 * @property BAssociation[] $associations
 * @mixin BFacetedSearchBehavior
 * @mixin BOfferBehavior
 * @mixin UploadBehavior
 * @mixin BProductCurrencyBehavior
 */
class BProduct extends BActiveRecord
{
	private $cityBool = false;
  const PARAM_ID_PREFIX = 'p';
  /**
   * @var array список параметров для выода в grid
   */
  public $parameterList = [];

  public $previewImage;

  /**
   * @var DaoParameter
   */
  protected $daoParameter;

  public function init()
  {
    parent::init();

    $this->daoParameter = new DaoParameter();
  }

  public function __get($name)
  {
    $fields = BProductAssignment::model()->getFields();

    if( $this->isParameter($name) )
    {
      $value = $this->getParameter($name);
    }
    else if( isset($fields[$name]) )
    {
      $relation = str_replace('_id', '', $name);
      $value = null;

      if( isset($this->getMetaData()->relations[$relation]) )
      {
        $relationValue = $this->getRelated($relation);

        if( is_array($relationValue) )
          $value = CHtml::listData($relationValue, 'id', 'id');

        else if( isset($relationValue->id) )
          $value = $relationValue->id;
      }
    }
    else
    {
      $value = parent::__get($name);
    }

    return $value;
  }

  public function __set($name, $value)
  {
    $fields = BProductAssignment::model()->getFields();

    if( isset($fields[$name]) )
      $this->$name = $value;
    else if( $this->isParameter($name) )
      $this->setParameter($name, $value);
    else
      parent::__set($name, $value);
  }

  public function __isset($name)
  {
    $fields = BProductAssignment::model()->getFields();

    if( isset($fields[$name]) )
      return true;
    else if( $this->isParameter($name) )
      return true;
    else
      return parent::__isset($name);
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('parent, position, visible, spec, novelty, main, dump, discount, archive, xml, xml_advert, xml_google, sale, recommendable, free_delivery', 'numerical', 'integerOnly' => true),
      array('sync_id, url, name, articul, alt_name', 'length', 'max' => 255),
      array('notice, content, video, weight, dimensions, cities', 'safe'),
      array('price, price_old, currency_id', 'numerical'),

      array('price_old', 'filter', 'filter' => function ($value) {
        if( PriceHelper::isEmpty($value) )
          return null;

        return $value;
      }),
      //array('price_old', 'compare', 'allowEmpty' => true, 'compareAttribute' => 'price', 'operator' => '>'),

      array('url', 'SUriValidator'),
      array('sync_id, name, url, articul', 'filter', 'filter' => array(Yii::app()->format, 'trim')),
      array('url', 'filter', 'filter' => array(Yii::app()->format, 'toLower')),

      //array('parent_id, section_id', 'required', 'except' => BModificationBehavior::SCENARIO_MODIFICATION),
      array(implode(", ", array_keys(BProductAssignment::model()->getFields())), 'safe'),

      array('hit, action', 'safe'),
      array('unit_in_pack, unit, min_order_count', 'numerical', 'integerOnly' => true),
      array('value_in_pack', 'numerical'),
      array('delivery_time, xml_sales_notes', 'safe'),
      array('expense_on_unit', 'safe'),
    );
  }

  public function behaviors()
  {
    $behaviors = [

      // Привязка изображений к параметрам
      'imageRelation' => [
        'class' => 'BImageRelation',
        'parameterNameKeys' => ['color']
      ],

      'uploadBehavior' => array(
        'class' => 'UploadBehavior',
        'validAttributes' => 'product_img'
      ),

      'associatedFilter' => array(
        'class' => 'AssociatedFilterBehavior',
      ),

      'currencyBehavior' => array('class' => 'BProductCurrencyBehavior'),
      /*  todo: не использоватьить с elasticSearch
            'facetedSearchBehavior' => array(
              'class' => 'BFacetedSearchBehavior'
            ),*/

      /*      'commonAssociationBehavior' => array(
              'class' => 'backend.modules.product.modules.commonAssociation.models.BCommonAssociationBehavior',
              'associationGroup' => 'color'
            ),*/
    ];
    $offerModule = Yii::app()->getModule('product')->getModule('offer');
    if( $offerModule->enabled )
    {
      $behaviors['updateProductPriceBehavior'] = ['class' => 'backend.modules.product.models.behaviors.BUpdateProductPriceBehavior'];
      $behaviors['offerBehavior'] = ['class' => 'offer.models.behaviors.BOfferBehavior'];
    }
    return $behaviors;
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_MANY, 'BProductAssignment', 'product_id'),
      'associations' => array(self::HAS_MANY, 'BAssociation', 'src_id', 'on' => 'src="bproduct"'),
      'products' => array(self::HAS_MANY, 'BProduct', 'dst_id', 'on' => 'dst="product"', 'through' => 'associations'),
      'partition' => array(self::HAS_MANY, 'BProductPartition', 'partition_id', 'through' => 'assignment'),
      'section' => array(self::HAS_MANY, 'BProductSection', 'section_id', 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'BProductCategory', 'category_id', 'through' => 'assignment'),
      'collection' => array(self::HAS_ONE, 'BProductCollection', 'collection_id', 'through' => 'assignment'),
      'type' => array(self::HAS_MANY, 'BProductType', 'type_id', 'through' => 'assignment'),
      'cities' => array(self::HAS_MANY, 'BProductCity', 'product'),
    );
  }

  public function beforeSave()
  {
    if( parent::beforeSave() )
    {
      if( empty($this->articul) )
        $this->articul = null;

		$productCityModel = new BProductCity();
		$productCityModel->deleteAllByAttributes(['product' => $this->getAttribute('id')]);
		foreach ($this->cities as $city) {
			if(!$city)
				continue;
			$test = new BProductCity();
			$test->product = $this->getAttribute('id');
			$test->city = $city;
			$test->save();
		}
      return true;
    }

    return false;
  }

  public function hasDiscount(): bool
  {
    return isset($this->discount_id) && $this->discount_id;
  }

  public function getImageTypes()
  {
    return array(
      'main' => 'Основное',
      'gallery' => 'Галерея',
      //'document' => 'Документ',
    );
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
    return CMap::mergeArray(parent::attributeLabels(), array(
      'partition_id' => 'Основной раздел',
      'product_img' => 'Изображения',
      'BProduct' => 'Продукты',

      'sync_id' => 'Код',
      'sale' => 'Тотальная распродажа',
      'hit' => 'Популярно',

      'action' => 'Акция',
      'novelty' => 'Новинка',
      'spec' => 'Лидер продаж',
      'discount' => 'Лучшая цена',
      'free_delivery' => 'Бесплатная доставка',

      'model' => 'Модель',
      'recommendable' => 'Рекомендуемое',
      'alt_name' => 'Алт. заголовок',
      'unit_in_pack' => 'Единица измерения',
      'value_in_pack' => 'Кол-во единиц в упак.',
      'unit' => 'Единица продажи',
      'min_order_count' => 'Мин. кол-во для продажи',
      'delivery_time' => 'Время доставки',
      'xml_sales_notes' => 'XML описание',
      'xml_advert' => 'Y-XML объявления',
      'xml_google' => 'G-XML FID',
      'xml' => 'Y-XML маркет',
      'currency_id' => 'Валюта',
      'expense_on_unit' => 'Расход на единицу',
      'price_raw' => 'Цена в валюте',
      'visible' => 'Видимость',
      'weight' => 'Вес с упаковкой (кг.)',
      'dimensions' => 'Габариты с упаковкой <br/>(дл./шир./выс.) (см.)',
		'cities' => 'Привязка к городам',
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   * @throws CException
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->together = true;
    $criteria->distinct = true; // если выключить будет быстрей, но нежно для фильтрации дублей множественных привязок

    $criteria->with = array('assignment' => [
      'select' => false,
    ]);

    // Если вкелючина сортировка по параметрам
    $param = str_replace('.desc', '', Yii::app()->request->getParam('sort'));
    if( $this->isParameter($param) )
    {
      $paramNameId = intval($this->clearParameter($param));
      $paramName = $this->daoParameter->getParameterNameByAttributes(['id' => $paramNameId]);
      if( $paramName['type'] == 'text' )
      {
        $criteria->select .= ', param.value AS '.$param;
        $criteria->join .= ' LEFT OUTER JOIN '.DaoParameter::PARAMETER_TABLE.' AS param ON param.product_id = t.id AND param.param_id = '.$paramNameId;
      }
      else
      {
        $criteria->select .= ', v.name AS '.$param;
        $criteria->join .= ' LEFT OUTER JOIN '.DaoParameter::PARAMETER_TABLE.' AS param ON param.product_id = t.id AND param.param_id = '.$paramNameId;
        $criteria->join .= ' LEFT OUTER JOIN '.DaoParameter::VARIANT_TABLE.' AS v ON param.variant_id = v.id';
      }
    }

    $criteria->compare('t.id', $this->id);

    foreach($this->getFilteredGridSettings() as $filteredGridSetting)
    {
      $attr = $filteredGridSetting->name;

      if( $filteredGridSetting->field_type == 'assignment' )
      {
        if( !is_array($this->$attr) )
        {
          $criteria->compare('assignment.'.$attr, $this->$attr);
        }
      }
      else if( $filteredGridSetting->field_type == 'product'  )  // Поле продукта
      {
        if( property_exists($this, $attr) || isset($this->getMetaData()->columns[$attr]) )
        {
          if( $filteredGridSetting->filter == BGridSettings::FILTER_COMPARE )
          {
            $criteria->compare('t.'.$attr, trim($this->{$attr}));
          }
          else if( $filteredGridSetting->filter == BGridSettings::FILTER_CONTAIN )
          {
            $criteria->compare('t.'.$attr, trim($this->{$attr}), true);
          }
        }
      }
      else if( $filteredGridSetting->field_type == 'parameter' )// параметер
      {
        if( is_numeric($attr) && !empty($this->parameterList[$attr]) )
        {
          $parameterCriteria = new CDbCriteria();
          $parameterCriteria->select = 'product_id';
          if( $filteredGridSetting->filter == BGridSettings::FILTER_CONTAIN )
          {
            $parameterCriteria->compare('param_id', $attr);
            $parameterCriteria->compare('`value`', trim($this->parameterList[$attr]), true);
          }
          else
          {
            $parameterCriteria->compare('param_id', $attr);
            $parameterCriteria->compare('variant_id', $this->parameterList[$attr]);
          }
          $parameterList = $this->daoParameter->getParametersByCriteria($parameterCriteria, false, 'product_id');
          if( $parameterList )
            $criteria->addInCondition('t.id', array_keys($parameterList));
          else
            $criteria->compare('t.id', 0);
        }
      }
    }

/*    foreach(BProductAssignment::model()->getFields() as $key => $field)
    {
      $attr = AssignmentHelper::fieldToType($key);
      //$attr = $key;
      if( !is_array($this->$key) )
      {
        $criteria->compare('assignment.'.$attr, $this->$key);
      }
    }*/

    return $criteria;
  }

  protected function getSearchParams()
  {
    $sortAttributes = array('*');

    foreach(BProductAssignment::model()->getFields() as $key => $field)
    {
      if( !is_array($this->$key) )
      {
        $sortAttributes[AssignmentHelper::fieldToType($key)] = array(
          'asc' => "assignment.{$key} ASC",
          'desc' => "assignment.{$key} DESC",
        );
      }
    }

    foreach(BGridSettings::model()->visible()->parameter()->findAll() as $gridSettings)
    {
      $sortAttributes[self::PARAM_ID_PREFIX.$gridSettings['name']] = [
        'asc' => self::PARAM_ID_PREFIX.$gridSettings['name']." ASC",
        'desc' => self::PARAM_ID_PREFIX.$gridSettings['name']." DESC",
      ];
    }

    $sort = new CSort();
    $sort->defaultOrder = ['id' => CSort::SORT_ASC];
    $sort->attributes = $sortAttributes;

    return array(
      'sort' => $sort,
    );
  }

  /**
   * @return BGridSettings[]
   * @throws CException
   */
  protected function getFilteredGridSettings()
  {
    Yii::import('backend.modules.settings.models.BGridSettings');

    return BGridSettings::model()->visible()->filter()->findAll();
  }

  protected function isParameter($name)
  {
    return is_numeric($this->clearParameter($name));
  }

  public function getParameter($paramNameId)
  {
    $paramNameId = $this->clearParameter($paramNameId);

    $value = Arr::get($this->parameterList, $paramNameId, []);

    return is_array($value) ? implode(', ', $value) : $value;
  }

  public function setParameter($name, $value)
  {
    if( !empty($value) )
    {
      $clearedName = $this->clearParameter($name);
      $this->parameterList[$clearedName] = $value;
    }
  }

  /**
   * Перфикс нужен для корректной работы js (jquery.ba-bbq.js)
   *
   * @param $name
   *
   * @return null|string|string[]
   */
  protected function clearParameter($name)
  {
    $clearedName = (preg_replace('/^'.self::PARAM_ID_PREFIX.'(\d+)$/', '$1', $name));

    return $clearedName;
  }
  
  public function getFrontendUrl()
  {
    $clearedName = $this->url;
    
    return "https://{$_SERVER['HTTP_HOST']}/p-{$this->url}/";
  }
}
