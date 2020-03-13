<?php

namespace argilla\modules\paymentSystem\tests\repository;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\components\PaymentSystemFactory;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\repository\MerchantRepository;
use argilla\modules\paymentSystem\tests\dataMapper\BaseDataMapperTest;
use argilla\modules\paymentSystem\value\FieldSchema;

class MerchantRepositoryTest extends BaseDataMapperTest
{
  protected $merchantRepository;

  protected $paymentSystemTypeDataMapper;

  protected $paymentSystemDataMapper;

  public function setUp()
  {
    parent::setUp();

    $this->paymentSystemTypeDataMapper = new PaymentSystemTypeDataMapper(new YiiDbConnection($this->dbConnection));
    $paymentSystemType = new PaymentSystemType();
    $paymentSystemType->setName('test');
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('login'));
    $paymentSystemType->fieldList()->append((new FieldSchema())->setName('password'));
    $this->paymentSystemTypeDataMapper->save($paymentSystemType);

    $this->merchantRepository = new MerchantRepository(new YiiDbConnection($this->dbConnection));
  }

  public function testInsertAndGetMerchant()
  {
    $merchant = new Merchant();
    $merchant->setName('ИП Тест');
    $merchant->setCode('test');
    $merchant->setDescription('test description');

    $factory = new PaymentSystemFactory(new YiiDbConnection($this->dbConnection));
    $paymentSystem = $factory->createByTypeId(1, ['login' => 'loginTest', 'password' => 'passwordTest']);
    $merchant->setPaymentSystemsList([$paymentSystem]);
    $this->merchantRepository->save($merchant);

    $result = $this->merchantRepository->getById(1);
    $this->assertEquals('ИП Тест', $result->getName());
    $this->assertEquals('test', $result->getCode());
    $this->assertEquals('test description', $result->getDescription());

    $this->assertEquals('loginTest', $result->getPaymentSystemsList()[0]->fieldList()->field('login')->getValue());
    $this->assertEquals('passwordTest', $result->getPaymentSystemsList()[0]->fieldList()->field('password')->getValue());
  }

  public function tearDown()
  {
    $this->dbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{merchant}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system_type}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}
