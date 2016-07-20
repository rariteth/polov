<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BActionPeriod model($class = __CLASS__)
 *
 * @property integer $action_id
 * @property BAction $action
 */
class BActionPeriod extends BDateTimePeriod
{
  public function rules()
  {
    return CMap::mergeArray(parent::rules(), array(
      array('action_id', 'required'),
      array('action_id', 'numerical', 'integerOnly' => true),
      array('action_id', 'safe', 'on' => 'search'),
    ));
  }

  public function relations()
  {
    return array(
      'action' => array(self::BELONGS_TO, 'BAction', 'action_id'),
    );
  }

  public function create($parentId)
  {
    $this->action_id = $parentId;
    parent::create($parentId);
  }
}