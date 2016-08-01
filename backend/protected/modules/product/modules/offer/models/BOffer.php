<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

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
 * @property BProduct $product
 */
class BOffer extends BActiveRecord
{
  /**
   * @var RemainderList
   */
  protected $remainderList;

  protected $productSyncId;

  protected $remainderManager;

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
    return array(
      'uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img'),
      'updateProductPrice' => array('class' => 'backend.modules.product.models.behaviors.BUpdateProductPriceBehavior')
    );
  }

  public function rules()
  {
    return array(
      array('product_id, name', 'required'),
      array('position, product_id, visible', 'numerical', 'integerOnly' => true),
      array('content, price, price_old', 'safe'),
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
      'product_id' => 'ID продукта'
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

  public function getRemainder($warehouseId)
  {
    $remainderManager = $this->getRemainderManager();

    if( $warehouse = Arr::get($remainderManager->getWarehouses(), $warehouseId) )
      return $this->getRemainderList()->getAmount($warehouse, $this);

    return '';
  }

  /**
   * @return RemainderManager
   */
  public function getRemainderManager()
  {
    if( is_null($this->remainderManager)  )
      $this->remainderManager = new RemainderManager();

    return $this->remainderManager;
  }

  public function getRemainderList()
  {
    if( is_null($this->remainderList) )
    {
      $this->setRemainderList($this->getRemainderManager()->createRemainderListByOffers(array($this)));
    }

    return $this->remainderList;
  }

  public function setRemainderList($remainderList)
  {
    $this->remainderList = $remainderList;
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