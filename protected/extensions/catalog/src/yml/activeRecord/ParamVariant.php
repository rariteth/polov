<?php


namespace argilla\catalog\yml\activeRecord;

/**
 * Class ParamVariant
 * @package argilla\catalog\yml\activeRecord
 *
 * @property-read integer $id
 * @property-read integer $param_id
 * @property-read integer $name
 * @property-read integer $yml_unit
 * @property-read integer $yml_value
 */
class ParamVariant extends \CActiveRecord
{

  // ------------------------------
  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product_param_variant}}';
  }
}