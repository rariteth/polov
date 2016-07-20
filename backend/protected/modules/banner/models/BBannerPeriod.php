<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BBannerPeriod model(string $class = __CLASS__)
 *
 * @property integer $banner_id
 * @property BBanner $banner
 */
class BBannerPeriod extends BDateTimePeriod
{
  public function rules()
  {
    return CMap::mergeArray(parent::rules(), array(
      array('banner_id', 'required'),
      array('banner_id', 'numerical', 'integerOnly' => true),
      array('banner_id', 'safe', 'on' => 'search'),
    ));
  }

  public function relations()
  {
    return array(
      'banner' => array(self::BELONGS_TO, 'BBanner', 'banner_id'),
    );
  }

  public function create($parentId)
  {
    $this->banner_id = $parentId;
    parent::create($parentId);
  }
}