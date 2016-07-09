<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BActionPeriod model($class = __CLASS__)
 *
 * @property integer $id
 * @property integer $action_id
 * @property integer $position
 * @property datetime $date_from
 * @property datetime $date_to
 * @property string $name
 *
 * @property BAction $action
 */
class BActionPeriod extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('action_id', 'required'),
      array('action_id, position', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 255),
      array('date_from, date_to', 'safe'),
      array('action_id, position, name', 'safe', 'on' => 'search'),
    );
  }

  public function behaviors()
  {
    return array(
      'dateFromFormatBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'date_from',
      ),
      'dateToFormatBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'date_to',
      )
    );
  }

  public function relations()
  {
    return array(
      'action' => array(self::BELONGS_TO, 'BAction', 'action_id'),
    );
  }

  public function create($actionId)
  {
    $this->action_id = $actionId;
    $this->date_from = '01.01.2001 00:00:01';
    $this->date_to = '31.12.2050 23:59:59';
    $this->save();
  }
}