<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 */

Yii::import('backend.modules.product.models.behaviors.*');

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
 * @property string $volume_id
 * @property string $notice
 * @property string $content
 * @property integer $set
 * @property integer $visible
 * @property integer $spec
 * @property integer $novelty
 * @property integer $discount
 * @property integer $main
 * @property integer $dump
 * @property integer $archive
 * @property integer $xml
 * @property integer $sale
 * @property integer $special_price
 * @property integer $section_id
 * @property integer $type_id
 * @property integer $category_id
 * @property integer $collection_id
 * @property string $sync_id
 * @property integer $recommendable
 * @property integer $quick_delivery
 * @property integer $available_for_order
 * @property integer $score_percent
 * @property integer $set_discount_matrix
 * @property integer $index_notice
 * @property integer $bottles_box
 * @property BProductAssignment $assignment
 * @property BAssociation[] $associations
 * @mixin BFacetedSearchBehavior
 */
class BProduct extends BActiveRecord
{
  public function __get($name)
  {
    $fields = BProductAssignment::model()->getFields();

    if( isset($fields[$name]) )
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
    else
      parent::__set($name, $value);
  }

  public function __isset($name)
  {
    $fields = BProductAssignment::model()->getFields();

    if( isset($fields[$name]) )
      return true;
    else
      return parent::__isset($name);
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('parent, position, visible, spec, novelty, main, dump, discount, archive, xml, sale, recommendable, quick_delivery, volume_id, index_notice, bottles_box', 'numerical', 'integerOnly' => true),
      array('sync_id, url, name, articul, alt_name', 'length', 'max' => 255),
      array('notice, content, video', 'safe'),
      array('price, price_old, rating, available_for_order, score_percent, set', 'numerical'),

      array('price_old', 'filter', 'filter' => function ($value)
      {
        if( PriceHelper::isEmpty($value) )
          return null;

        return $value;
      }),
      array('price_old', 'compare', 'allowEmpty' => true, 'compareAttribute' => 'price', 'operator' => '>'),

      array('url', 'SUriValidator'),
      array('sync_id, name, url, articul', 'filter', 'filter' => array(Yii::app()->format, 'trim')),
      array('url', 'filter', 'filter' => array(Yii::app()->format, 'toLower')),

      array('section_id', 'required', 'except' => BModificationBehavior::SCENARIO_MODIFICATION),
      array(implode(", ", array_keys(BProductAssignment::model()->getFields())), 'safe'),

      array('hit, action', 'safe'),
      array('video, model, set_discount_matrix', 'safe')
    );
  }

  public function behaviors()
  {
    return array(
      'uploadBehavior' => array(
        'class' => 'UploadBehavior',
        'validAttributes' => 'product_img'
      ),
      'facetedSearchBehavior' => array(
        'class' => 'BFacetedSearchBehavior'
      ),
      'associatedFilter' => array(
        'class' => 'AssociatedFilterBehavior',
      ),
      'updateProductPrice' => array(
        'class' => 'backend.modules.product.models.behaviors.BUpdateProductPriceBehavior',
      ),
      'commonAssociationBehavior' => array(
        'class' => 'backend.modules.product.modules.commonAssociation.models.BCommonAssociationBehavior',
        'associationGroup' => 'color'
      ),
      'commonAssociationYearBehavior' => array(
        'class' => 'backend.modules.product.modules.commonAssociation.models.BCommonAssociationBehavior',
        'associationGroup' => 'year'
      ),
      'jsonFieldBehavior' => ['class' => 'frontend.extensions.set.JsonFieldBehavior', 'field' => 'set_discount_matrix']
    );
  }

  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_MANY, 'BProductAssignment', 'product_id'),
      'associations' => array(self::HAS_MANY, 'BAssociation', 'src_id', 'on' => 'src="bproduct"'),
      'products' => array(self::HAS_MANY, 'BProduct', 'dst_id', 'on' => 'dst="product"', 'through' => 'associations'),
      //'partition' => array(self::HAS_ONE, 'BProductPartition', 'partition_id', 'through' => 'assignment'),
      'section' => array(self::HAS_ONE, 'BProductSection', 'section_id', 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'BProductCategory', 'category_id', 'through' => 'assignment'),
      //'collection' => array(self::HAS_ONE, 'BProductCollection', 'collection_id', 'through' => 'assignment'),
      'type' => array(self::HAS_ONE, 'BProductType', 'type_id', 'through' => 'assignment'),
      'year' => array(self::HAS_ONE, 'BProductYear', 'year_id', 'through' => 'assignment'),
      'country' => array(self::HAS_ONE, 'BProductCountry', 'country_id', 'through' => 'assignment'),
      'region' => array(self::HAS_ONE, 'BProductRegion', 'region_id', 'through' => 'assignment'),
      'district' => array(self::HAS_ONE, 'BProductDistrict', 'district_id', 'through' => 'assignment'),
      'volume' => array(self::BELONGS_TO, 'BProductVolume', 'volume_id'),
      //'videos' => array(self::HAS_MANY, 'BProductVideo', 'parent'),
    );
  }

  public function beforeSave()
  {
    if( parent::beforeSave() )
    {
      if( empty($this->articul) )
        $this->articul = null;

      return true;
    }

    return false;
  }

  public function getImageTypes()
  {
    return array(
      'main' => 'Основное',
      'gallery' => 'Галерея',
      'document' => 'Документ',
    );
  }

  public function getParameterVariants($key)
  {
    $variants = array();
    $parameter = BProductParamName::model()->findByAttributes(array('key' => $key));

    if( $parameter )
      $variants = $parameter->variants;

    return $variants;
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'partition_id' => 'Основной раздел',
      'region_id' => 'Регион',
      'district_id' => 'Район',
      'product_img' => 'Изображения',
      'BProduct' => 'Продукты',
      'spec' => 'Лидер продаж',
      'sync_id' => 'Код',
      'sale' => 'Тотальная распродажа',
      'hit' => 'Хит_продаж',
      'action' => 'Акция',
      'rating' => 'Рейтинг',
      'video' => 'Видео',
      'model' => 'Модель',
      'videos' => 'Видео',
      'volume_id' => 'Объем',
      'recommendable' => 'Лидер продаж',
      'alt_name' => 'Алт. заголовок',
      'quick_delivery' => 'Срочная доставка',
      'available_for_order' => 'Доступно для заказа',
      'score_percent' => 'Бонус(%)',
      'set' => 'Сет',
      'index_notice' => 'Индексировать описание',
      'bottles_box' => 'Бутылок в ящике',
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->together = true;
    $criteria->distinct = true; // если выключить будет быстрей, но нежно для фильтрации дублей множественных привязок

    $criteria->with = array('assignment' => [
      'select' => false,
    ]);

    $criteria->compare('t.id', $this->id);

    foreach($this->getFilteredGridSettings() as $filteredGridSetting)
    {
      if( property_exists($this, $filteredGridSetting->name) || isset($this->getMetaData()->columns[$filteredGridSetting->name]) )
      {
        if( $filteredGridSetting->filter == BGridSettings::FILTER_COMPARE )
        {
          $criteria->compare('t.'.$filteredGridSetting->name, trim($this->{$filteredGridSetting->name}));
        }
        else if( $filteredGridSetting->filter == BGridSettings::FILTER_CONTAIN )
        {
          $criteria->compare('t.'.$filteredGridSetting->name, trim($this->{$filteredGridSetting->name}), true);
        }
      }
    }

    foreach(BProductAssignment::model()->getFields() as $key => $field)
    {
      if( !is_array($this->$key) )
      {
        $criteria->compare('assignment.'.$key, $this->$key);
      }
    }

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

    $sort = new CSort();
    $sort->defaultOrder = 't.id ASC';
    $sort->attributes = $sortAttributes;

    return array(
      'sort' => $sort,
    );
  }

  /**
   * @return BGridSettings[]
   */
  protected function getFilteredGridSettings()
  {
    Yii::import('backend.modules.settings.models.BGridSettings');

    return BGridSettings::model()->visible()->filter()->findAll();
  }
}
