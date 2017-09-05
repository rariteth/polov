<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');
/**
 * Class BFacetParameter
 *
 * @method static BFacetParameter model(string $class = __CLASS__)
 *
 * @property integer $id;
 * @property string $name;
 * @property string $parameter;
 * @property string $alias;
 * @property string $field_type;
 * @property string $data_type;
 * @property integer $filter_type;
 * @property integer $visible;
 */
class BFacetParameter extends FacetParameter
{
  public static $FIELD_TYPES = ['product' => 'Поле продукта', 'assignment' => 'Раздел', 'parameter' => 'Параметр'];

  public static $DATA_TYPES = ['string' => 'Строка', 'integer' => 'Целое число', 'float' => 'Float'];

  public static $FILTER_TYPES = ['checkbox' => 'Checkbox', 'radio' => 'Radio', 'range' => 'Range', 'slider' => 'Slider'];

  use BackendActiveRecordTrait;

  public function tableName()
  {
    return '{{faceted_parameter}}';
  }

  public function rules()
  {
    return [
      ['field_type, data_type, filter_type', 'required'],
      ['parameter, alias', 'length', 'max' => 255],
      ['field_type, data_type', 'length', 'max' => 10],
      ['visible', 'numerical', 'integerOnly' => true]
    ];
  }

  public function getFieldType()
  {
    return Arr::get(self::$FIELD_TYPES, $this->field_type, '');
  }

  public function getDataType()
  {
    return Arr::get(self::$DATA_TYPES, $this->data_type, '');
  }

  public function getFilterType()
  {
    return Arr::get(self::$FILTER_TYPES, $this->filter_type, '');
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'field_type' => 'Тип поля',
      'parameter' => 'Элемент филтра',
      'alias' => 'Алиас',
      'data_type' => 'Тип данных',
      'visible' => 'Вид'
    ]);
  }
}