<?php
/**
 * @author Vladimir Utenkov <utenkov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.order
 *
 * Class OrderProductHistory
 *
 * @property int $order_product_id
 * @property int $id
 * @property integer $type
 * @property string $url
 * @property string $img
 * @property string $articul
 * @property string $external_id
 *
 * @property Product $product
 */
class OrderProductHistory extends FActiveRecord
{
  public function rules()
  {
    return [
      ['order_product_id, id, type', 'required'],
      ['url, img, articul, external_id', 'safe'],
    ];
  }

  public function relations()
  {
    return array(
      'product' => array(self::BELONGS_TO, 'Product', 'id'),
    );
  }

  public function getOwner()
  {
    /** @var CActiveRecord $class */
    $class = $this->type == 'ProductOffer' ? 'ProductOffer' : 'Product';
    return $class::model()->findByPk($this->id);
  }
}