<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.banner.models
 *
 * @method static BBanner model(string $class = __CLASS__)
 *
 * @property integer $id
 *
 * @property integer $position
 * @property integer $location
 *
 * @property string $title
 * @property string $url
 * @property string $img
 *
 * @property integer $swd_w
 * @property integer $swd_h
 *
 * @property string $code
 *
 * @property string $pagelist
 * @property string $pagelist_exc
 *
 * @property boolean $new_window
 * @property boolean $visible
 * @property BBannerPeriod[] periods
 */
class BBanner extends BActiveRecord
{
  const MIN_DATE = '01.01.2001 00:00:01';

  const MAX_DATE = '31.12.2050 23:59:59';
  /**
   * @return array validation rules for model attributes.
   */
  public function rules()
  {
    return array(
      array('location, title', 'required'),
      array('position, swf_w, swf_h, new_window, visible', 'numerical', 'integerOnly' => true),
      array('title, url, location', 'length', 'max' => 255),
      array('pagelist, pagelist_exc, code', 'safe'),
    );
  }

  public function behaviors()
  {
    return array(
      'uploadBehavior' => array(
        'class' => 'UploadBehavior', 'validAttributes' => 'img'
      ),
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, 'BBannerPeriod', 'banner_id'),
    );
  }

  public function getPeriod()
  {
    if( !empty($this->periods) )
    {
      $min = min(array_map(function ($item) {
        return self::MIN_DATE != $item->date_from ? $item->date_from : '';
      }, $this->periods));

      $max = max(array_map(function ($item) {
        return self::MAX_DATE != $item->date_to ? $item->date_to : '';
      }, $this->periods));

      return trim($min.' - '.$max);
    }

    return '';
  }

  protected function afterSave()
  {
    parent::afterSave();

    if( empty($this->periods) )
    {
      $period = new BBannerPeriod();
      $period->banner_id = $this->getPrimaryKey();
      $period->date_from = self::MIN_DATE;
      $period->date_to = self::MAX_DATE;
      $period->save();
    }
  }


  /**
   * @return array customized attribute labels (name=>label)
   */
  public function attributeLabels()
  {
    return array(
      'id'           => '#',
      'position'     => 'Позиция',
      'location'     => 'Расположение',
      'getLocation'  => 'Расположение',
      'title'        => 'Название',
      'url'          => 'URL',
      'img'          => 'Изображение',
      'swf_w'        => 'Ширина для SWF',
      'swf_h'        => 'Высота для SWF',
      'code'         => 'Код',
      'pagelist'     => 'Список страниц',
      'pagelist_exc' => 'Исключения из списка',
      'new_window'   => 'В новом окне',
      'visible'      => 'Вид',
      'upload'       => 'Изображение',
      'periods'      => 'Временные интервалы',
      'period'       => 'Срок действия',
    );
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('title', $this->title, true);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('location', $this->location);

    return $criteria;
  }
}