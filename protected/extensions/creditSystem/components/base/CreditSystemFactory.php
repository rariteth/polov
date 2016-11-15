<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.creditSystem.components.*');
Yii::import('frontend.extensions.creditSystem.components.base.*');
Yii::import('frontend.extensions.creditSystem.components.buyOnCreditSystem.*');
Yii::import('frontend.extensions.creditSystem.components.directCreditSystem.*');
Yii::import('frontend.extensions.creditSystem.components.russianStandardCreditSystem.*');
Yii::import('frontend.extensions.creditSystem.CreditSystem');
/**
 * Class CreditSystemFactory
 */
class CreditSystemFactory
{
  /**
   * @param string $type
   *
   * @return CreditSystemInterface
   */
  public function create($type)
  {
    switch($type)
    {
      case CreditSystem::BUY_ON_CREDIT:
        $creditSystem = new BuyOnCreditSystem();
        $creditSystem->setConfig(new BuyOnCreditConfig('boccredit.php'));
        break;

      case CreditSystem::RUSSIAN_STANDARD:
        $creditSystem = new RussianStandardCreditSystem();
        $creditSystem->setConfig(new RussianStandardConfig('rscredit.php'));
        break;

      case CreditSystem::DIRECT_CREDIT:
        $creditSystem = new DirectCreditSystem();
        $creditSystem->setConfig(new DirectCreditConfig('dcredit.php'));
        break;

      default:
        throw new RuntimeException('Не верный тип кредитной системы');
    }

    return $creditSystem;
  }
}