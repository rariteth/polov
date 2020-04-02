<?php

namespace argilla\modules\paymentSystem\dataMapper;

use argilla\core\db\dbConnectionBridge\DbConnectionInterface;
use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\paymentSystem\components\PaymentSystemFactory;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;

class PaymentSystemDataMapper
{
  private $dao;

  private $dbConnection;

  public function __construct(DbConnectionInterface $connection)
  {
    $this->dao = new \DaoCommon('{{payment_system}}', $connection->getDbConnection());
    $this->dbConnection = $connection;
  }

  public function save($merchantId, $paymentSystemTypeId, array $customFields)
  {
    $paymentSystemFactory = new PaymentSystemFactory($this->dbConnection);

    $paymentSystem = $paymentSystemFactory->createByTypeId($paymentSystemTypeId, $customFields);

    $keys = [
      'merchant_id' => $merchantId,
      'payment_system_type_id' => $paymentSystemTypeId
    ];

    $data = ['custom_fields' => json_encode($paymentSystem->fieldList())];

    $this->dao->insertOrUpdate($keys, $data);
  }

  /**
   * @param $merchantId
   *
   * @return PaymentSystemInterface[]
   */
  public function getAllByMerchantId($merchantId): array
  {
    $data = $this->dao->getAll(['merchant_id' => $merchantId]);

    if( empty($data) )
      return [];

    return $this->createPaymentSystemList($data);
  }

  public function getByMerchantIdAndPaymentSystemTypeId(int $merchantId, int $paymentSystemTypeId): ?PaymentSystemInterface
  {
    $data = $this->dao->getAll(['merchant_id' => $merchantId, 'payment_system_type_id' => $paymentSystemTypeId]);

    if( empty($data) )
      return null;

    $list = $this->createPaymentSystemList($data);

    return reset($list);
  }

  private function createPaymentSystemList(array $data)
  {
    $paymentSystemTypeIdList = array_unique(array_map(function (array $datum) {
      return $datum['payment_system_type_id'];
    }, $data));

    $paymentSystemTypeDataMapper = new PaymentSystemTypeDataMapper($this->dbConnection);
    $paymentSystemTypeList = [];
    foreach($paymentSystemTypeDataMapper->getAll($paymentSystemTypeIdList) as $paymentSystemType)
    {
      $paymentSystemTypeList[$paymentSystemType->getId()] = $paymentSystemType;
    }

    return array_map(function (array $datum) use ($paymentSystemTypeList) {

      $paymentSystemType = $paymentSystemTypeList[$datum['payment_system_type_id']];

      $paymentSystem = new PaymentSystem();
      $paymentSystem->setName($paymentSystemType->getName());
      $paymentSystem->setActive($paymentSystemType->isActive());
      $paymentSystem->setDescription($paymentSystemType->getDescription());
      $paymentSystem->setTypeId($paymentSystemType->getId());
      $paymentSystem->setFactoryClass($paymentSystemType->getFactoryClass());
      $paymentSystem->setMerchantId($datum['merchant_id']);

      $values = json_decode($datum['custom_fields'], true);
      array_walk($values, function (array $item) use ($paymentSystem, $paymentSystemType) {
        $field = clone $paymentSystemType->fieldList()->field($item['name']);
        $field->setValue($item['value']);
        $paymentSystem->fieldList()->append($field);
      });

      return $paymentSystem;
    }, $data);
  }
}