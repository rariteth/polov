<?php
/**
 * @author Vladimir Utenkov <utenkov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.order.models
 *
 * @method static BOrderPaymentType model(string $className = __CLASS__)
 *
 * @property int $id
 * @property integer $parent_id
 * @property string $name
 * @property int $position
 * @property string $notice
 * @property string $hint
 * @property int $visible
 *
 * @property BOrderPaymentTypeItem
 */
class BOrderPaymentType extends BActiveRecord
{
  const CASH = 1;

  const NON_CASH = 2;

  const EPAY = 3;

  /**
   * @return array
   */
  public function rules()
  {
    return array(
      array('name', 'required'),
      array('notice, hint, position, visible, parent_id', 'safe'),
      array('retailcrm_code', 'length', 'max' => 255),
      array('1c_id, 1c_name', 'safe')
    );
  }

  public function relations()
  {
    return array(
      'items' => array(self::HAS_MANY, 'BOrderPaymentTypeItem', 'order_delivery_type_id'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'hint' => 'Подсказка',
      'payment_id' => 'Родитель',
      'retailcrm_code' => 'Код в RetailCrm',
    ]);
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
    if (!empty($this->retailcrm_code))
      $criteria->compare('retailcrm_code', $this->retailcrm_code);
    return $criteria;
  }
}