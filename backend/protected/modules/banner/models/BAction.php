<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.filter.components.BFilterManager');
/**
 * Class BAction
 * @method static BAction model($class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property integer $partition_id
 * @property string $name
 * @property string $notice
 * @property string $content
 * @property string $timer_until
 * @property string $img
 * @property boolean $visible
 *
 * @property BActionPeriod[] periods
 */
class BAction extends BActiveRecord
{
  /**
   * @return array validation rules for model attributes.
   */
  public function rules()
  {
    return array(
      array('name, url, partition_id', 'required'),
      array('position, visible', 'numerical', 'integerOnly' => true),
      array('timer_until, notice, content', 'safe'),
      array('name', 'length', 'max' => 255),
    );
  }

  public function behaviors()
  {
    return array(
      'uploadBehavior' => array(
        'class' => 'UploadBehavior', 'validAttributes' => 'img'
      ),
      'DateFormatBehavior' => array(
        'class' => 'DateFormatBehavior',
        'attribute' => 'timer_until',
      )
    );
  }

  public function relations()
  {
    return array(
      'periods' => array(self::HAS_MANY, 'BActionPeriod', 'action_id'),
      'partition' => array(self::BELONGS_TO, 'BProductPartition', 'partition_id'),
    );
  }

  protected function afterSave()
  {
    parent::afterSave();

    if( empty($this->periods) )
    {
      $period = new BActionPeriod();
      $period->create($this->getPrimaryKey());
    }

    $filterManager = new BFilterManager();
    $filterManager->doAssociationBySourceModel($this, 'BProduct');
  }

  public function getPeriod()
  {
    return BActionPeriod::model()->periodsToString($this->periods);
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'periods' => 'Временные интервалы',
      'timer_until' => 'Таймер до...',
      'partition_id' => 'Основной раздел',
      'period' => 'Срок действия',
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('name', $this->name, true);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('partition_id', $this->partition_id);

    return $criteria;
  }
}