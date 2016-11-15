<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\domains;

class Payment extends \argilla\ext\order\entity\Payment
{
  const BUY_ON_CREDIT = 4;

  const RUSSIAN_STANDARD = 5;

  const DIRECT_CREDIT = 7;

  const TYPE_CASH = 1;

  const TYPE_CARD_ON_DELIVERY = 8;

  const TYPE_ECASH = 12;

  public function isCredit()
  {
    return in_array($this->getTypeId(), [self::BUY_ON_CREDIT, self::RUSSIAN_STANDARD, self::DIRECT_CREDIT]);
  }
}