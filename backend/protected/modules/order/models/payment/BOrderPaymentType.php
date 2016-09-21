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
 * @property string $name
 * @property int $position
 * @property string $notice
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
      array('notice, position, visible', 'safe'),
      array('1c_id, 1c_name', 'safe')
    );
  }

  public function relations()
  {
    return array(
      'items' => array(self::HAS_MANY, 'BOrderPaymentTypeItem', 'order_delivery_type_id'),
    );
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

    return $criteria;
  }
}