<?php

Yii::import('backend.modules.product.models.behaviors.BProductCurrencyBehavior');

/**
 * @method static BOffer model(string $class = __CLASS__)
 * @property integer $id
 * @property integer $position
 * @property integer $product_id
 * @property string $name
 * @property string $price
 * @property string $image
 * @property string $content
 * @property string $visible
 * @property string $name_suffix
 * @property BProduct $product
 * @mixin BRemaindersBehavior
 * @mixin BUpdateProductPriceBehavior
 * @mixin BOfferCurrencyBehavior
 */
class BOffer extends BActiveRecord
{
  protected $productSyncId;
    
  /**
   * @var
   */
  private $productOffers;

  public function tableName()
  {
    return '{{product_offer}}';
  }

  public function behaviors()
  {
    $behaviors = [
      'uploadBehavior' => ['class' => 'UploadBehavior', 'validAttributes' => 'img'],
      'updateProductPrice' => ['class' => 'backend.modules.product.models.behaviors.BUpdateProductPriceBehavior'],
    ];
    $behaviors['remainderBehavior'] = ['class' => 'backend.modules.product.models.behaviors.BRemaindersBehavior'];
    $behaviors['currencyBehavior'] = ['class' => BOfferCurrencyBehavior::class];

    return $behaviors;
  }

  public function rules()
  {
    return array(
      array('product_id, name', 'required'),
      array('position, product_id, visible, availability_count', 'numerical', 'integerOnly' => true),
      array('content, price, price_old, name_suffix, articul, min_order_count, value_in_pack, unit', 'safe'),
      array('dump', 'numerical', 'integerOnly' => true),
    );
  }

  public function relations()
  {
    return array(
      'product' => array(self::BELONGS_TO, 'BProduct', 'product_id'),
      'assignment' => array(self::BELONGS_TO, 'BProductAssignment', array('product_id' => 'product_id')),
      'section' => array(self::HAS_MANY, 'BProductSection', 'section_id', 'through' => 'assignment'),
      'category' => array(self::HAS_ONE, 'BProductCategory', 'category_id', 'through' => 'assignment'),
      'collection' => array(self::HAS_ONE, 'BProductCollection', 'collection_id', 'through' => 'assignment'),
      'action' => array(self::HAS_MANY, 'BProductParam', array('product_id' => 'product_id')),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'productSyncId' => 'XML ID продукта',
      'sync_id' => 'Код',
      'product_id' => 'ID продукта',
      'header' => 'Название',
      'currencyName' => 'Валюта',
      'price_raw' => 'Цена в валюте',
      'dump' => 'Наличие',
      'availability_count' => 'В наличии (кол-во)',
      'min_order_count' => 'Мин. кол-во для продажи',
      'value_in_pack' => 'Кол-во единиц в упак.',
      'unit' => 'Единица продажи',
      'name_suffix'=>'Суффикс заголовка предложения',
      'visible' => 'Видимость'
    ]);
  }

  public function getByProductId($productId)
  {
    if( is_null($this->productOffers) )
    {
      $this->productOffers = $this->findAllByAttributes(array('product_id' => $productId));
    }

    return $this->productOffers;
  }

  public function getProductSyncId()
  {
    if( !$this->isNewRecord && isset($this->product) )
      return $this->product->sync_id;

    return $this->productSyncId;
  }

  public function setProductSyncId($productSyncId)
  {
    $this->productSyncId = $productSyncId;
  }

  public function getHeader()
  {
    $header = [$this->name];
    if( !empty($this->name_suffix) )
      $header[] = $this->name_suffix;

    return implode(' ', $header);
  }

  public function setPrice($price)
  {
    if( !$this->hasDiscount() )
      $this->price = $price;
    else
    {
      $discountService = new \argilla\modules\discount\components\DiscountService();
      $discountService->updateOfferPrice($this, $price);
    }
  }

  public function hasDiscount(): bool
  {
    return isset($this->discount_id) && $this->discount_id;
  }
    
  public function getList($data)
  {
    $data = CHtml::listData($data, 'id', 'name');
    
    foreach($data as $value => $name)
      $options[$value]= $name;
    
    return $options;
  }

  /**
   * @return array of search params
   */
  protected function getSearchParams()
  {
    $sort = new CSort();
    $sort->attributes = array(
      'productSyncId' => array(
        'asc' => 'product.sync_id ASC',
        'desc' => 'product.sync_id DESC',
      ),
      '*',
    );

    return array(
      'sort' => $sort,
    );
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
      
    $criteria->together = true;
    $criteria->distinct = true; // если выключить будет быстрей, но нежно для фильтрации дублей множественных привязок
    $criteria->with = array('product','assignment' => [
      'select' => false,
    ]);


    if($section = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'section'))
      $criteria->compare('assignment.section_id', $section);

    if($category = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'category'))
      $criteria->compare('assignment.category_id', $category);
      
    if($collection = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'collection'))
      $criteria->compare('assignment.collection_id', $collection);
      
    if($action = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'action')){
        $criteria->with[] = 'action';
        $criteria->compare('action.variant_id', $action);
    }
      
    if( $productSyncId = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'productSyncId') )
      $criteria->compare('product.sync_id', $productSyncId);
      
    $criteria = parent::getSearchCriteria($criteria);


    return $criteria;
  }
}