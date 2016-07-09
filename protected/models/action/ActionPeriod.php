<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static ActionPeriod model($class = __CLASS__)
 *
 * @property integer $id
 * @property integer $action_id
 * @property integer $position
 * @property datetime $date_from
 * @property datetime $date_to
 * @property string $name
 *
 * @property Action $action
 */
class ActionPeriod extends FActiveRecord
{
  public function relations()
  {
    return array(
      'action' => array(self::BELONGS_TO, 'Action', 'action_id'),
    );
  }
}