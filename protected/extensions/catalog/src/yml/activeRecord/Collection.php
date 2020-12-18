<?php


namespace argilla\catalog\yml\activeRecord;

/**
 * Class /**
 * @package argilla\catalog\yml\activeRecord
 *
 * @property-read integer $id
 * @property-read integer $visible
 * @property-read integer $position
 * @property-read string $url
 * @property-read string $name
 * @property-read string $img
 * @property-read integer $notice
 * @property-read integer $xml_exclude
 *
 * @property-read Assignment[] | null $assignments
 * @property-read Product[] | null $products
 */
class Collection extends \CActiveRecord
{

  // ------------------------------
  public function relations(): array
  {
    return [
      'assignments' => [self::HAS_MANY, Assignment::class, 'collection_id'],
      'products' => [self::HAS_MANY, Product::class, ['product_id' => 'id'], 'through' => 'assignments'],
    ];
  }

  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product_collection}}';
  }
}