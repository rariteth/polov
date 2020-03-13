<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');
Yii::import('backend.modules.product.models.FacetParameter');
Yii::import('backend.modules.product.components.FilterData');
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
 * @property integer $use_custom_items;
 * @property string $default_value;
 * @property integer $show_one;
 * @property string $notice;
 * @property integer $slider_step;
 * @property integer $slider_border_range;
 * @property integer $empty_missing;
 * @property string $groups_json;
 * @property string $multiselect;
 * @property integer $collapsed;
 * @property BFacetVariant[] $items
 */
class BFacetParameter extends FacetParameter
{
  use BackendActiveRecordTrait;

  const RANGE = 'range';

  const SLIDER = 'slider';

  public static $FIELD_TYPES = ['product' => 'Поле продукта', 'assignment' => 'Раздел', 'parameter' => 'Параметр'];

  public static $DATA_TYPES = ['string' => 'Строка', 'integer' => 'Целое число', 'float' => 'Float'];

  public static $FILTER_TYPES = ['input' => 'Checkbox/Radio', self::RANGE => 'Range', 'slider' => 'Slider', 'color' => 'Color', 'sorting' => 'Сортировка'];

  public static $SORTING_TYPES = [0 => 'По алфавиту', 1 => 'По позиции'];

  protected $sliderPrefix = 'slider_';

  protected $data;

  public function relations()
  {
    return [
      'items' => [self::HAS_MANY, 'BFacetVariant', ['parameter' => 'parameter'], 'order' =>  'IF(position=0, 1, 0), position ASC'],
    ];
  }

  public function tableName()
  {
    return '{{faceted_parameter}}';
  }

  public function rules()
  {
    return [
      ['field_type, data_type, filter_type', 'required'],
      ['parameter, alias, name', 'length', 'max' => 255],
      ['field_type, data_type, default_value', 'length', 'max' => 10],
      ['notice, groups_json', 'safe'],
      ['multiselect, visible, position, use_custom_items, hidden, show_popular, show_one', 'numerical', 'integerOnly' => true],
      ['slider_step, slider_border_range, empty_missing, parent, sorting_type, collapsed', 'numerical', 'integerOnly' => true],
      ['eval_code', 'checkEvalCode'],
      ['alias', 'sliderPrefixValidator'],
    ];
  }

  public function beforeSave()
  {
    if( is_array($this->groups_json) )
      $this->groups_json = json_encode($this->groups_json);

    if( $this->isNewRecord )
      return true;

    if( $filterData = Yii::app()->request->getPost('FilterData') )
    {
      $data = [];
      foreach($filterData as $item)
      {
        $allEmptyVal = true;
        foreach($item as $val)
        {
          if( !empty($val) )
          {
            $allEmptyVal = false;
            break;
          }
        }

        if( $allEmptyVal )
          continue;

        $filterDataModel = new FilterData();
        $filterDataModel->setParent($this);
        $filterDataModel->setParameters($item);

        $data[] = $filterDataModel;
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
        $range = new FilterData();
        $range->setParameters($item);
        $range->primaryKey = $key;
        $this->data[] = $range;
      }
    }

    if( !is_array($this->groups_json) )
      $this->groups_json = json_decode($this->groups_json);
  }

  public function getData()
  {
    return $this->data;
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'field_type' => 'Тип поля',
      'filter_type' => 'Тип фильтра',
      'parameter' => 'Элемент фильтра',
      'alias' => 'Алиас',
      'data_type' => 'Тип данных',
      'visible' => 'Включен',
      'use_custom_items' => 'Свои значения фильтра',
      'name' => 'Название',
      'default_value' => 'Значение по умолчанию',
      'hidden' => 'Скрытый',
      'show_popular' => 'Показывать сначала популярное',
      'position' => 'Позиция',
      'show_one' => 'Показывать если доступно одно значение',
      'notice' => 'Подсказка',
      'slider_step' => 'Шаг',
      'slider_border_range' => 'Округление границ до',
      'empty_missing' => 'Не индексировать пустые значения',
      'parent' => 'Родительски элемент',
      'sorting_type' => 'Сортировка',
      'groups_json' => 'Группа',
      'multiselect' => 'Множественный выбор',
      'collapsed' => 'Свернутый'
    ]);
  }

  public function checkEvalCode()
  {
    if( !empty($this->eval_code) )
    {
      try
      {
        $daoProduct = new DaoProduct();
        $testProduct = $daoProduct->getProductByAttributes([]);
        $result = \argilla\elasticSearch\common\components\ESHelper::evalExpression($this->eval_code, ['value' => 1, 'product' => $testProduct]);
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

  public function sliderPrefixValidator($attr)
  {
    if( $this->filter_type != self::SLIDER )
      return;

    if( !preg_match('/^'.$this->sliderPrefix.'.*/', $this->alias) )
    {
      $this->addError('alias', 'Для слайдера обазателен alias с префиксом '.$this->sliderPrefix.'. Пример: '.$this->sliderPrefix.'price');
    }
  }
}