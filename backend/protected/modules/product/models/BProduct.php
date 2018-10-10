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
 * @property integer $sale
 * @property integer $quick_delivery
 * @property integer $free_delivery
 * @property integer $section_id
 * @property integer $type_id
 * @property integer $category_id
 * @property integer $collection_id
 * @property string $sync_id
 * @property integer $recommendable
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
      array('parent, position, visible, spec, novelty, main, dump, discount, archive, xml, sale, recommendable, quick_delivery, free_delivery', 'numerical', 'integerOnly' => true),
      array('sync_id, url, name, articul, alt_name', 'length', 'max' => 255),
      array('notice, content, video', 'safe'),
      array('price, price_old, price_raw, unit', 'numerical'),
      
      array('price_old', 'filter', 'filter' => function ($value) {
        if( PriceHelper::isEmpty($value) )
          return null;
        
        return $value;
      }),
      array('price_old', 'compare', 'allowEmpty' => true, 'compareAttribute' => 'price', 'operator' => '>'),
      
      array('url', 'SUriValidator'),
      array('sync_id, name, url, articul', 'filter', 'filter' => array(Yii::app()->format, 'trim')),
      array('url', 'filter', 'filter' => array(Yii::app()->format, 'toLower')),
      
      //array('parent_id, section_id', 'required', 'except' => BModificationBehavior::SCENARIO_MODIFICATION),
      array(implode(", ", array_keys(BProductAssignment::model()->getFields())), 'safe'),
      
      array('hit, action', 'safe'),
      array('video, model, ts_create', 'safe')
    );
  }
  
  public function behaviors()
  {
    return array(
      'uploadBehavior' => array(
        'class' => 'UploadBehavior',
        'validAttributes' => 'product_img'
      ),
/*      'facetedSearchBehavior' => array(
        'class' => 'BFacetedSearchBehavior'
      ),*/
      'associatedFilter' => array(
        'class' => 'AssociatedFilterBehavior',
      ),
      'currencyBehavior' => [
        'class' => 'BProductCurrencyBehavior'
      ],
      /*      'updateProductPrice' => array(
              'class' => 'backend.modules.product.models.behaviors.BUpdateProductPriceBehavior',
            ),*/
      /*      'commonAssociationBehavior' => array(
              'class' => 'backend.modules.product.modules.commonAssociation.models.BCommonAssociationBehavior',
              'associationGroup' => 'color'
            ),*/
      /*      'commonAssociationYearBehavior' => array(
              'class' => 'backend.modules.product.modules.commonAssociation.models.BCommonAssociationBehavior',
              'associationGroup' => 'year'
            ),*/
    );
  }
  
  public function relations()
  {
    return array(
      'assignment' => array(self::HAS_MANY, 'BProductAssignment', 'product_id'),
      'associations' => array(self::HAS_MANY, 'BAssociation', 'src_id', 'on' => 'src="bproduct"'),
      'products' => array(self::HAS_MANY, 'BProduct', 'dst_id', 'on' => 'dst="product"', 'through' => 'associations'),
      'partition' => array(self::HAS_ONE, 'BProductPartition', 'partition_id', 'through' => 'assignment'),
      //'section' => array(self::HAS_ONE, 'BProductSection', 'section_id', 'through' => 'assignment'),
      'country' => array(self::HAS_ONE, 'BProductCountry', 'country_id', 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'BProductCategory', 'category_id', 'through' => 'assignment'),
      'collection' => array(self::HAS_ONE, 'BProductCollection', 'collection_id', 'through' => 'assignment'),
      //'type' => array(self::HAS_ONE, 'BProductType', 'type_id', 'through' => 'assignment'),
    
    );
  }
  
  public function beforeSave()
  {
    if( parent::beforeSave() )
    {
      if( empty($this->articul) )
        $this->articul = null;
      
      if( $this->isNewRecord )
        $this->novelty = 1;
      
      $this->setTsCreate();
      
      return true;
    }
    
    return false;
  }
  
  public function setTsCreate()
  {
    if( !empty($this->novelty) && self::model()->findByAttributes(['id' => $this->id, 'novelty' => 0]) )
      $this->ts_create = Date('Y-m-d H:i:s');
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
      
      'sync_id' => 'Код',
      'sale' => 'Тотальная распродажа',
      'hit' => 'Популярно',
      
      'action' => 'Акция',
      'novelty' => 'Новинка',
      'spec' => 'Хит продаж',
      'discount' => 'Лучшая цена',
      'quick_delivery' => 'Быстрая доставка',
      'free_delivery' => 'Бесплатная доставка',
      
      'rating' => 'Рейтинг',
      'video' => 'Видео',
      'model' => 'Модель',
      'videos' => 'Видео',
      'recommendable' => 'Рекомендуем',
      'alt_name' => 'Алт. заголовок',
      'unit' => 'Единица товара',
      'width' => 'Ширина',
      'width_unit' => 'Единица ширина',
      'length' => 'Длина',
      'length_unit' => 'Единица длины',
      'rapport' => 'Раппорт',
      'rapport_unit' => 'Единица раппорта',
      'currency_id' => 'Валюта',
      'price_raw' => 'Цена в валюте',
      'price' => 'Цена &#8381;',
      'price_old' => 'Старая цена &#8381;'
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
  
  public function getUrl($absolute = false)
  {
    static $pattern;
    
    $template = 'product/one';
    $data = array(
      'url' => $this->url,
      'partition' => Arr::get($this->partition, 'url'),
      'category' => Arr::get($this->category, 'url'),
      'collection' => Arr::get($this->collection, 'url'),
    );
    
    if( null === $pattern )
    {
      $pattern = '';
      $routes = require_once(Yii::app()->basePath.'/../../protected/config/routes.php');
      foreach($routes as $route)
      {
        if( $template == $route[0] )
          $pattern = $route['pattern'];
      }
    }
    
    if( !empty($pattern) )
    {
      $url = $pattern;
      foreach($data as $key => $value)
        $url = preg_replace('~<'.$key.'[^>]*?>~is', $value, $url);
      
      return '/'.$url;
    }
    
    return $absolute ? Yii::app()->createAbsoluteUrl($template, $data) : Yii::app()->createUrl($template, $data);
  }
}
