<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BannerPeriod model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $banner_id
 * @property integer $position
 * @property datetime $date_from
 * @property datetime $date_to
 * @property string $name
 *
 * @property Banner $banner
 */
class BannerPeriod extends SActiveRecord
{
  public function relations()
  {
    return array(
      'banner' => array(self::BELONGS_TO, 'Banner', 'banner_id'),
    );
  }
}