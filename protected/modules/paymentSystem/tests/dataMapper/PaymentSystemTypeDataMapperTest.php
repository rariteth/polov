<?php

namespace argilla\modules\paymentSystem\tests\dataMapper;

use argilla\core\db\dbConnectionBridge\YiiDbConnection;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\value\FieldSchema;

class PaymentTypeDataMapperTest extends BaseDataMapperTest
{
  public function testInsert()
  {
    $dm = new PaymentSystemTypeDataMapper(new YiiDbConnection($this->dbConnection));

    $test = new PaymentSystemType();
    $test->setName('test');
    $test->setDescription('description');
    $test->setActive(1);
    $test->fieldList()->append((new FieldSchema())
      ->setName('pass')
      ->setDescription('Пароль')
      ->setRequired(1)
    );
    $test->fieldList()->append((new FieldSchema())
      ->setName('userId')
      ->setDescription('номер договора')
      ->setRequired(1)
    );

    $test->setFactoryClass('PaymentService');

    $dm->save($test);

    /** @var PaymentSystemType[] $data */
    $data = $dm->getAll();

    $this->assertEquals('1', $data[0]->getId());
    $this->assertEquals('test', $data[0]->getName());
    $this->assertEquals('description', $data[0]->getDescription());
    $this->assertEquals('PaymentService', $data[0]->getFactoryClass());

  }

  public function tearDown()
  {
    $this->dbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
    $this->dbConnection->commandBuilder->createSqlCommand("TRUNCATE TABLE `{{payment_system_type}}`")->execute();
    $this->dbConnection->commandBuilder->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
  }
}