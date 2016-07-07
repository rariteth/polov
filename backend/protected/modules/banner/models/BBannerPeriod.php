<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BBannerPeriod model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $banner_id
 * @property integer $position
 * @property datetime $date_from
 * @property datetime $date_to
 * @property string $name
 *
 * @property BBanner $banner
 */
class BBannerPeriod extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('banner_id', 'required'),
      array('banner_id, position', 'numerical', 'integerOnly' => true),
      array('name', 'length', 'max' => 255),
      array('date_from, date_to', 'safe'),
      array('banner_id, position, name', 'safe', 'on' => 'search'),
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
      'banner' => array(self::BELONGS_TO, 'BBanner', 'banner_id'),
    );
  }
}