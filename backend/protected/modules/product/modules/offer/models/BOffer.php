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
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'productSyncId' => 'XML ID продукта',
      'sync_id' => 'XML ID',
      'product_id' => 'ID продукта',
      'header' => 'Заголовок',
      'currencyName' => 'Валюта',
      'price_raw' => 'Цена в валюте',
      'availability_count' => 'В наличии (кол-во)',
      'min_order_count' => 'Мин. кол-во для продажи',
      'value_in_pack' => 'Кол-во единиц в упак.',
      'unit' => 'Единица продажи',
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
    $criteria->with = array('product');

    $criteria = parent::getSearchCriteria($criteria);

    if( $productSyncId = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'productSyncId') )
      $criteria->compare('product.sync_id', $productSyncId);

    return $criteria;
  }
}