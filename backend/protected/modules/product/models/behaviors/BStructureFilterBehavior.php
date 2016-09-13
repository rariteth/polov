<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример использования:
 *
 * 'structureFilterBehavior' => [
 *   'class' => 'BStructureFilterBehavior',
 *   'filterByAttribute' => 'partition_id',
 *   'label' => 'Раздел'
 * ]
 */
/**
 * Class BStructureFilterBehavior Поведение для фильтрации параметром по атрибуту структуры (section_id и т.п.)
 * @property BProductParamName $owner
 */
class BStructureFilterBehavior extends SBehavior
{
  public $label;

  public $filterByAttribute = 'section_id';

  public $filterBy;

  protected $recordsCache;

  public function init()
  {
    parent::init();

    $this->attachEventHandler('onBeforeSearch', [$this, 'onBeforeSearch']);
  }

  public function onBeforeSearch(CEvent $event)
  {
    $filterByProperty = $this->filterBy;

    /**
     * @var CDbCriteria $criteria
     */
    $criteria = $event->params['criteria'];

    $assignmentCondition = '';
    switch($filterByProperty)
    {
      case '':
        break;

      case 'common':
        $assignmentCondition .= '(assignment.{filterField} IS NULL OR assignment.{filterField} = 0)';
        break;

      default:
        $assignmentCondition .= ' assignment.{filterField} = :value';
        $criteria->params[':value'] = $filterByProperty;
        break;
    }
    if( !empty($assignmentCondition) )
    {
      $assignmentCondition = strtr($assignmentCondition, ['{filterField}' => Yii::app()->db->schema->quoteColumnName($this->filterByAttribute)]);
      $criteria->addCondition($assignmentCondition);
    }
  }


  public function getRecords()
  {
    if( is_null($this->recordsCache) )
    {
      $this->recordsCache = $this->getFilterModel()->listData();
    }

    return $this->recordsCache;
  }


  public function getFilterColumnName()
  {
    if( $this->owner->isGroup() )
    {
      if( empty($this->owner->assignment) || empty($this->owner->assignment->{$this->filterByAttribute}) )
        return '[Общий]';

      if( $records = $this->getRecords() )
        return $records[$this->owner->assignment->{$this->filterByAttribute}];
    }

    return '';
  }

  public function getFilterBy()
  {
    return $this->filterBy;
  }

  public function setFilterBy($filterBy)
  {
    $this->filterBy = $filterBy;
  }

  public function createGridColumn()
  {
    $model = $this->getFilterModel();
    $filterData = CMap::mergeArray(['common' => '[Общие]'], $model::listData());

    return [
      'name' => 'filterBy',
      'filter' => $filterData,
      'htmlOptions' => ['prompt' => '[Все]'],
      'header' => $this->label,
      'value' => '$data->getFilterColumnName()'
    ];
  }

  /**
   * @return BActiveRecord
   */
  public function getFilterModel()
  {
    $model = 'B'.AssignmentHelper::fieldToModel($this->filterByAttribute);
    return $model::model();
  }
}