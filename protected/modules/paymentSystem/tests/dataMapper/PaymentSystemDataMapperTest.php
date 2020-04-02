<?php

namespace argilla\modules\paymentSystem\tests\dataMapper;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\abstracts\PaymentServiceFactoryInterface;
use argilla\modules\paymentSystem\dataMapper\MerchantDataMapper;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemDataMapper;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\tests\components\PaymentServiceFactory;
use argilla\modules\paymentSystem\value\FieldSchema;

class PaymentSystemDataMapperTest extends BaseDataMapperTest
{
  public function setUp()
  {
    parent::setUp();

    $merchant = new Merchant();
    $merchant->setId(1);

    $merchantDataMapper = new MerchantDataMapper(new YiiDbConnection($this->dbConnection));
    $merchantDataMapper->insert($merchant);

    $pstdm = new PaymentSystemTypeDataMapper(new YiiDbConnection($this->dbConnection));

    $paymentSystemType = new PaymentSystemType();
    $paymentSystemType->setName('test');
    $paymentSystemType->setFactoryClass(PaymentServiceFactory::class);
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('login'));
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('password'));

    $pstdm->save($paymentSystemType);
  }

  public function testSave()
  {
    $psdm = new PaymentSystemDataMapper(new YiiDbConnection($this->dbConnection));
    $psdm->save(1, 1, [
      'login' => 'logintest',
      'password' => 'passwordtest'
    ]);

    $data = $psdm->getAllByMerchantId(1);

    $this->assertCount(1, $data);
    $this->assertEquals('test', $data[0]->getName());
    $this->assertEquals('logintest', $data[0]->fieldList()->field('login')->getValue());
    $this->assertEquals('passwordtest', $data[0]->fieldList()->field('password')->getValue());

    $this->assertInstanceOf(PaymentServiceFactoryInterface::class, $data[0]->getPaymentServiceFactory());
  }

  public function tearDown()
  {
    $this->dbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system_type}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{merchant}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}
