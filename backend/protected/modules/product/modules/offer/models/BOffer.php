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
   * @var
   */
  private $productOffers;

  public function tableName()
  {
    return '{{product_offer}}';
  }

  public function behaviors()
  {
    return array('uploadBehavior' => array('class' => 'UploadBehavior', 'validAttributes' => 'img'));
  }

  public function rules()
  {
    return array(
      array('product_id, name', 'required'),
      array('position, product_id, visible', 'numerical', 'integerOnly' => true),
      array('content, price', 'safe'),
    );
  }

  public function relations()
  {
    return array(
      'product' => array(self::BELONGS_TO, 'BProduct', 'product_id'),
    );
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
    if( isset($this->product) )
      return $this->product->sync_id;

    return '1234';
    //return $this->product->sync_id;
  }

  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    if( $productSyncId = Arr::get(Yii::app()->request->getQuery(__CLASS__, []), 'productSyncId') )
      $criteria->compare('product.sync_id', $productSyncId);

    return $criteria;
  }
}