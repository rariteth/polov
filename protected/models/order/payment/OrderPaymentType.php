<?php
/**
 * @author Vladimir Utenkov <utenkov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.order
 */

/**
 * Class OrderPaymentType
 * @method static OrderPaymentType model(string $className = __CLASS__)
 * @property int $id
 * @property integer $parent_id
 * @property string $name
 * @property int $position
 * @property string $notice
 * @property string $hint
 * @property bool $visible
 */
class OrderPaymentType extends FActiveRecord
{
  const CASH = 1;

  const NON_CASH = 2;

  const E_PAY_CARD = 3;

  const BUY_ON_CREDIT = 4;

  const RUSSIAN_STANDARD = 5;

  const DIRECT_CREDIT = 7;

  const BANK_CARD_ON_RECEIPT = 8;

  const E_PAY = 12;

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return [
      'condition' => $alias.'.visible = :visible',
      'order' => $alias.'.position',
      'params' => [
        ':visible' => '1',
      ],
    ];
  }

  public function regionScope()
  {
  /*    if( !(isset(Yii::app()->location) && (Yii::app()->location->isMoscow() || Yii::app()->location->isMoscowRegion())) )
    {
      $this->getDbCriteria()->addNotInCondition('id', [self::CASH, self::BANK_CARD_ON_RECEIPT]);
    }*/

    return $this;
  }

  public function getLabel()
  {
    $html = '';
    $html .= '<span class="item--icon"><img src="/i/pay-icon-'.$this->id.'.png" alt=""></span>';
    $html .= '<span class="item--name bb">'.$this->name.$this->notice.'</span>';

    if( !empty($this->hint) )
    {
      $html .= '<a href="#payment-popup-'.$this->id.'" class="js-overlay">Подробнее</a>';

      $html .= '<div class="popup mobile-full-size-popup js-popup" id="payment-popup-'.$this->id.'">
              <span class="popup--close js-popup-close"></span><div class="s18 bb uppercase m15 popup--caption">'.$this->name.'</div>
              <div class="text-container normal-m s14">'.$this->hint.'</div></div>';
    }

    return $html;
  }

  public function getTypesByBasketContent()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('parent_id', 0);

    $this->checkRussianStandard($criteria);

    return $this->findAll($criteria);
  }

  /**
   * @param null|FOrderForm $sender
   *
   * @return string
   */
  public function getChildForm($sender = null)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('parent_id', $this->id);
    $this->checkRussianStandard($criteria);

    if( !($childrenItems = $this->findAll($criteria)) )
      return '';

    $paymentForm = $sender->getPaymentForm();
    $formSessionStorage = new FormSessionStore($paymentForm->formName);
    $data = $formSessionStorage->getDataByModel($paymentForm->getModel());
    $selected = Arr::get(Arr::get($data, 'payment_type_id', []), $this->id);

    $name = 'OrderPayment[payment_type_id]'.'['.$this->id.']';
    $output = CHtml::radioButtonList($name, $selected, CHtml::listData($childrenItems, 'id', 'name'));

    return $output;
  }

  protected function checkRussianStandard(CDbCriteria $criteria)
  {
    if( $controller = Yii::app()->controller )
    {
      if( $controller->basket->hasSpecialProducts() )
        $criteria->compare('id', '<>'.self::RUSSIAN_STANDARD);
    }
  }
}