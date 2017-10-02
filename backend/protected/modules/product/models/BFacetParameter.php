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
 * @property string $filter_type;
 * @property string $filter_data;
 * @property integer $visible;
 * @property string $eval_code;
 */
class BFacetParameter extends FacetParameter
{
  const RANGE = 'range';

  public static $FIELD_TYPES = ['product' => 'Поле продукта', 'assignment' => 'Раздел', 'parameter' => 'Параметр'];

  public static $DATA_TYPES = ['string' => 'Строка', 'integer' => 'Целое число', 'float' => 'Float'];

  public static $FILTER_TYPES = ['checkbox' => 'Checkbox', 'radio' => 'Radio', self::RANGE => 'Range', 'slider' => 'Slider'];

  use BackendActiveRecordTrait;

  protected $data;

  public function tableName()
  {
    return '{{faceted_parameter}}';
  }

  public function rules()
  {
    return [
      ['field_type, data_type, filter_type', 'required'],
      ['parameter, alias, name', 'length', 'max' => 255],
      ['field_type, data_type', 'length', 'max' => 10],
      ['visible', 'numerical', 'integerOnly' => true],
      ['eval_code', 'checkEvalCode']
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

  public function beforeSave()
  {
    if( $this->isNewRecord )
      return true;

    if( $filterRangeData = Yii::app()->request->getPost('FilterRange') )
    {
      $data = [];
      foreach($filterRangeData as $item)
      {
        if( empty($item['from']) && empty($item['to']) )
          continue;

        $data[] = $item;
      }

      $this->filter_data = json_encode($data);
    }

    return true;
  }

  public function afterFind()
  {
    $this->data = [];

    if( $data = json_decode($this->filter_data, true) )
    {
      foreach($data as $key => $item)
      {
        $range = new FilterRange();
        $range->from = $item['from'];
        $range->to = $item['to'];
        $range->primaryKey = $key;
        $this->data[] = $range;
      }
    }
  }

  public function getData()
  {
    return $this->data;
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

  public function checkEvalCode()
  {
    if( !empty($this->eval_code) )
    {
      try
      {
        $result = eval("\$value=1;".$this->eval_code);
        if( $result === null )
          $this->addError('eval_code', 'Поле должно содежать return');
      }
      catch(Exception $e)
      {
        $this->addError('eval_code', $e->getMessage());
      }
    }

    return true;
  }
}