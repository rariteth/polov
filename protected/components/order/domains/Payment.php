<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\order\domains;

class Payment extends \argilla\order\entity\Payment
{
  const BUY_ON_CREDIT = 4;

  const RUSSIAN_STANDARD = 5;

  const DIRECT_CREDIT = 7;

  const TYPE_CASH = 1;

  /** Банковский перевод  */
  const NON_CASH = 2;

  /** Банковской картой на сайте */
  const TYPE_CARD = 3;

  const TYPE_CARD_ON_DELIVERY = 8;

  /** Электронные деньги */
  const TYPE_ECASH = 12;

  public function isEPay()
  {
    return true;
    return in_array($this->getTypeId(), [self::TYPE_CARD, self::TYPE_ECASH]);
  }

  public function isCredit()
  {
    return in_array($this->getTypeId(), [self::BUY_ON_CREDIT, self::RUSSIAN_STANDARD, self::DIRECT_CREDIT]);
  }
}