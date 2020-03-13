<?php

namespace argilla\modules\remainder\components\logisticRules;

use argilla\modules\paymentSystem\entity\Merchant;

class LogisticRuleFactory
{
  public static function build(Merchant $merchant): LogisticRuleInterface
  {
    if( !$merchant->getDealer() )
      return new RuleNone($merchant);

    $logisticRule = $merchant->getDealer()->getLogisticRule();

    if( $logisticRule->isByMerchant() )
      return new RuleByMerchant($merchant);

    if( $logisticRule->isByDealer() )
      return new RuleByDealer($merchant);

    return new RuleNone($merchant);
  }
}