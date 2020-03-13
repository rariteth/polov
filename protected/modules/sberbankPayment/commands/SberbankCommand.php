<?php
namespace argilla\modules\sberbankPayment\commands;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemDataMapper;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\remainder\RemainderConfig;
use argilla\modules\remainder\RemainderModule;

class SberbankCommand extends \CConsoleCommand
{
  public function actionCreatePaymentSystem($merchantId, $login, $password, $useHold = true)
  {
    $dbConnection = new YiiDbConnection(RemainderConfig::getInstance()->getDbConnection());
    $paymentSystemDataMapper = new PaymentSystemDataMapper($dbConnection);

    $paymentSystemTypeDataMapper = new PaymentSystemTypeDataMapper($dbConnection);
    $paymentSystemType = $paymentSystemTypeDataMapper->getByName('sberbank');
    $paymentSystemType->getId();

    $filedValues = [
      'login' => $login,
      'password' => $password,
      'holdMode' => $useHold
    ];

    $paymentSystemDataMapper->save($merchantId, $paymentSystemType->getId(), $filedValues);
  }
}