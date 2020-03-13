<?php
use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\remainder\RemainderConfig;
use argilla\modules\sberbankPayment\PaymentServiceFactory;

Yii::import('frontend.modules.paymentSystem.migrations.m000000_000000_new_payment_schema');

class m000000_000000_add_payment_type_sberbank extends CDbMigration
{
  public function up()
  {
    $migration = new m000000_000000_new_payment_schema();
    $migration->up();

    $this->insertPaymentSystemsData();
  }

  public function down()
  {
    echo "m000000_000000_add_payment_type_sberbank does not support migration down.\n";

    return false;
  }

  private function insertPaymentSystemsData()
  {
    $paymentSystemTypeMapper = new PaymentSystemTypeDataMapper(new YiiDbConnection(RemainderConfig::getInstance()->getDbConnection()));

    $paymentSystemType = new PaymentSystemType();
    $paymentSystemType->setName('sberbank');
    $paymentSystemType->setDescription('Сбербанк');
    $paymentSystemType->setActive(1);
    $paymentSystemType->setFactoryClass(PaymentServiceFactory::class);

    $loginField = new FieldSchema();
    $loginField->setName('login');
    $loginField->setRequired(true);
    $paymentSystemType->fieldList()->append($loginField);

    $passField = new FieldSchema();
    $passField->setName('password');
    $passField->setRequired(true);
    $paymentSystemType->fieldList()->append($passField);

    $holdField = new FieldSchema();
    $holdField->setName('holdMode');
    $holdField->setRequired(true);
    $holdField->setValue(true);
    $paymentSystemType->fieldList()->append($holdField);

    $debugField = new FieldSchema();
    $debugField->setName('debugMode');
    $debugField->setRequired(true);
    $debugField->setValue(true);
    $paymentSystemType->fieldList()->append($debugField);

    $paymentSystemTypeMapper->save($paymentSystemType);
  }
}