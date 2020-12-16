<?php


namespace argilla\catalog\yml\activeRecord;

/**
 * Class Offer
 * @package argilla\catalog\yml\activeRecord
 *
 * @property-read integer $id
 * @property-read string $articul
 * @property-read integer $position
 * @property-read integer $product_id
 * @property-read string $name
 * @property-read string $url
 * @property-read string $price
 * @property-read string $price_old
 * @property-read integer $visible
 * @property-read integer $dump
 *
 * @property-read Product $product
 * @property OfferParam[] $params
 */

class Offer extends \CActiveRecord
{

  // ------------------------------

  public function relations(): array
  {
    return [
      'product' => [
        self::BELONGS_TO,
        Product::class,
        'product_id',
      ],
      'params' => [
        self::HAS_MANY,
        OfferParam::class,
        'offer_id',
      ],
    ];
  }

  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product_offer}}';
  }

}