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
 * @property string $location
 * @property string $group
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
  /**
   * @return array validation rules for model attributes.
   */
  public function rules()
  {
    return array(
      array('location, title', 'required'),
      array('position, swf_w, swf_h, new_window, visible', 'numerical', 'integerOnly' => true),
      array('title, url, location, group', 'length', 'max' => 255),
      array('pagelist, pagelist_exc, code', 'safe'),
    );
  }

  public function behaviors()
  {
    return array(
      'uploadBehavior' => array(
        'class' => 'UploadBehavior', 'validAttributes' => 'img, img_mobile'
      ),
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, 'BBannerPeriod', 'banner_id', 'order' => 'position'),
    );
  }

  public function getPeriod()
  {
    return BBannerPeriod::model()->periodsToString($this->periods);
  }

  protected function afterSave()
  {
    parent::afterSave();

    if( empty($this->periods) )
    {
      $period = new BBannerPeriod();
      $period->create($this->getPrimaryKey());
    }
  }

  /**
   * @return array customized attribute labels (name=>label)
   */
  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'position' => 'Позиция',
      'location' => 'Расположение',
      'getLocation' => 'Расположение',
      'title' => 'Название',
      'swf_w' => 'Ширина для SWF',
      'swf_h' => 'Высота для SWF',
      'code' => 'Код',
      'pagelist' => 'Список страниц',
      'pagelist_exc' => 'Исключения из списка',
      'new_window' => 'В новом окне',
      'periods' => 'Временные интервалы',
      'period' => 'Срок действия',
      'img' => 'Изображение',
      'img_mobile' => 'Изображение для мобильного',
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    parent::getSearchCriteria($criteria);

    $criteria->compare('title', $this->title, true);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('location', $this->location);
    $criteria->compare('pagelist', $this->pagelist, true);

    return $criteria;
  }
}