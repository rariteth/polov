<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.settings.models
 */

Yii::import('backend.modules.product.models.*');


/**
 * Class BGridSettings
 *
 * @method static BGridSettings model(string $class = __CLASS__)
 * @method BGridSettings visible()
 * @method BGridSettings filter()
 * @method BGridSettings parameter()
 *
 * @property integer $id
 * @property integer $position
 * @property string $name
 * @property string $field_type
 * @property string $header
 * @property string $class
 * @property integer $filter
 * @property integer $grid
 * @property integer $visible
 */
class BGridSettings extends BActiveRecord
{
  const FILTER_DISABLE = 0;

  const FILTER_COMPARE = 1;

  const FILTER_CONTAIN = 2;

  const FILTER_AUTOCOMPLETE = 3;

  public static $labels = array(
    self::FILTER_DISABLE  => 'Отключен',
    self::FILTER_COMPARE => 'Совпадает',
    self::FILTER_CONTAIN => 'Содержит',
    self::FILTER_AUTOCOMPLETE => 'Автоподсказка'
  );

  public $gridModel = 'BProduct';

  public function tableName()
  {
    return "{{settings_grid}}";
  }

  public function rules()
  {
    return array(
      array('name', 'required'),
      array('position, visible, filter, grid', 'numerical', 'integerOnly' => true),
      array('name, header, class, filter, field_type', 'length', 'max' => 255),
      array('id, position, name, header', 'safe', 'on' => 'search'),
      ['class', 'checkAllowedField']
    );
  }

  public function scopes()
  {
    $alias = $this->getTableAlias();

    return array(
      'visible' => array(
        'condition' => $alias.'.visible=1'
      ),
      'filter' => array(
        'condition' => $alias.'.filter>0'
      ),
      'parameter' => array(
        'condition' => "{$alias}.name REGEXP '^[0-9]+$'"
      )
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Поле',
      'header' => 'Заголовок',
      'class' => 'Тип колонки в grid',
      'filter' => 'Фильтр',
      'field_type' => 'Тип поля',
      'grid' => 'Показывать в grid'
    ));
  }

  public function getFilter()
  {
    if( !empty($this->filter) )
    {
      switch($this->filter)
      {
        case BGridSettings::FILTER_AUTOCOMPLETE:
          return BGridSettings::FILTER_AUTOCOMPLETE;
        break;

        default:
          return null;
      }
    }

    return false;
  }

  public function getColumnType()
  {
    return array(
      'OnFlyEditField' => 'onfly редактирование',
      'JToggleColumn' => 'переключатель (обновляет grid)',
      'BToggleColumn' => 'переключатель (обновляет себя)',
      'BEditColumn' => 'ссылка на поле',
      'BProductAssignmentColumn' => 'привязка',
      'BDateColumn' => 'дата/время',
    );
  }

  public function checkAllowedField()
  {
    if( $this->field_type == 'assignment' )
    {
      if($this->class != 'BProductAssignmentColumn')
      {
        $this->addError('class', 'Для текущего поля "Действие в grid" должно быть "привязка"');
        return false;
      }
    }
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('position', $this->position);
    $criteria->compare('filter', $this->filter);
    $criteria->compare('grid', $this->grid);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('class', $this->class, true);
    $criteria->compare('header', $this->header, true);

    return $criteria;
  }
}