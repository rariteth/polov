<?php


namespace argilla\catalog\yml\activeRecord;


/**
 * Class ProductParam
 * @package argilla\catalog\yml\activeRecord
 *
 * @property-read integer $id
 * @property-read integer $param_id
 * @property-read integer $product_id
 * @property-read integer $variant_id
 * @property ParamName $name
 * @property ParamVariant $variant
 */
class ProductParam extends \CActiveRecord
{
  // ------------------------------
  public function relations(): array
  {
    return [
      'name' => [
        self::BELONGS_TO,
        ParamName::class,
        'param_id',
        'together' => true
      ],
      'variant' => [
        self::BELONGS_TO,
        ParamVariant::class,
        'variant_id',
        'together' => true
      ],
    ];
  }

  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product_param}}';
  }
}