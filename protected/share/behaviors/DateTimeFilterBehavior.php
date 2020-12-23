<?php

namespace argilla\share\behaviors;

use CDbCriteria;
use CEvent;
use CSafeValidator;
use SActiveRecordBehavior;
use Utils;

/**
 * Поведение реализует фильтрацию по периоду дат
 * Пример подключения поведения:
 * <pre>
 *  'dateTimeFilterBehavior' => [
 *    'class' => \argilla\share\behaviors\DateTimeFilterBehavior::class,
 *    'attribute' => 'date_time',
 *  ]
 * </pre>
 * Пример подключения фильтра в BGridView
 * <pre>
 *  $this->widget('BGridView', array(
 *    'filter' => $model,
 *    'dataProvider' => $dataProvider,
 *       'columns' => array(
 *        array('name' => 'date',
 *          'class' => BDatePickerColumn::class,
 *          'value' => function($data) {return  $data->fDate.' '.$data->fTime;}
 *        ),
 *  ...
 * </pre>
 */
class DateTimeFilterBehavior extends SActiveRecordBehavior
{

  public $attribute;

  /**
   * @var string
   */
  public $date_from;

  /**
   * @var string
   */
  public $date_to;

  public function init()
  {
    parent::init();

    $validator = new CSafeValidator();
    $validator->attributes = array('date_from', 'date_to');
    $validator->on = array('search' => 'search');
    $this->owner->validatorList->add($validator);

    $this->owner->attachEventHandler('onBeforeSearch', array($this, 'beforeSearch'));
  }

  public function beforeSearch(CEvent $event)
  {
    /**
     * @var CDbCriteria $criteria
     */
    $criteria = $event->params['criteria'];

    if( !empty($this->date_from) || !empty($this->date_to) )
      $criteria->addBetweenCondition($this->attribute, Utils::dayBegin($this->date_from), Utils::dayEnd($this->date_to));

    return $criteria;
  }
}