<?php


namespace argilla\catalog\yml\activeRecord;


/**
 * Class Assignment
 * @package argilla\catalog\yml\activeRecord
 *
 * @property int id
 * @property int partition_id
 * @property int product_id
 * @property int section_id
 * @property int type_id
 * @property int category_id
 * @property int collection_id
 * @property int visible
 *
 * @property-read Partition $partition
 * @property-read Section $section
 * @property-read Type $type
 * @property-read Product $product
 */
class Assignment extends \CActiveRecord
{

  // ------------------------------
  public function relations(): array
  {
    return [
      'partition' => [self::BELONGS_TO, Type::class, 'partition_id'],
      'section' => [self::BELONGS_TO, Type::class, 'section_id'],
      'type' => [self::BELONGS_TO, Type::class, 'type_id'],
      'product' => [self::BELONGS_TO, Product::class, 'product_id'],
    ];
  }

  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product_assignment}}';
  }
}
