<?php

namespace argilla\modules\promoCode\models;

use BActiveRecord, Yii;
use CDbCriteria;
use CMap;

/**
 * Class BPromoCodePopup
 * @method static BPromoCode model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $promocode
 * @property string $notice
 * @property string $timer
 * @property integer $active
 */
class BPromoCodePopup extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('promocode, notice', 'required'),
      array('timer', 'safe'),
      array('active', 'numerical', 'integerOnly' => true),
      array('active', 'default', 'value' => 1),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'promocode' => 'Промо код',
      'notice' => 'Код банера',
      'timer' => 'Срок действия (Таймер)',
      'active' => 'Действующий',
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id);
    $criteria->compare('promocode', $this->promocode, true);
    $criteria->compare('active', $this->active);

    return $criteria;
  }
}