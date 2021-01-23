<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BDateTimePeriod model($class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property datetime $date_from
 * @property datetime $date_to
 * @property string $name
 */
abstract class BDateTimePeriod extends BActiveRecord
{
  const MIN_DATE = '01.01.2001 00:00:01';

  const MAX_DATE = '31.12.2050 23:59:59';

  public function rules()
  {
    return array(
      array('position', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 255),
      array('date_from, date_to', 'safe'),
      array('position, name', 'safe', 'on' => 'search'),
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

  public function create($parentId)
  {
    $this->date_from = self::MIN_DATE;
    $this->date_to = self::MAX_DATE;
    $this->save();
  }

  public function periodsToString($periods)
  {
    if( !empty($periods) )
    {
      $min = min(array_map(function ($item) {
        return BDateTimePeriod::MIN_DATE != $item->date_from ? $item->date_from : '';
      }, $periods));

      $max = max(array_map(function ($item) {
        return BDateTimePeriod::MAX_DATE != $item->date_to ? $item->date_to : '';
      }, $periods));

      return trim($min.' - '.$max);
    }

    return '';
  }
}