<?php


namespace argilla\catalog\yml\activeRecord;


/**
 * Class ParameterName
 * @package argilla\catalog\yml\activeRecord
 *
 *
 * @property-read integer $id
 * @property-read string $name
 * @property-read string $type
 * @property-read integer $yandex_yml
 * @property-read string $yandex_yml_name
 */
class ParamName extends \CActiveRecord
{

  // ------------------------------
  public static function model($className = __CLASS__)
  {
    return parent::model(self::class);
  }

  public function tableName(): string
  {
    return '{{product_param_name}}';
  }
}