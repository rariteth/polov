<?php
namespace argilla\modules\paymentSystem\components;

use argilla\core\db\dbConnectionBridge\DbConnectionInterface;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemTypeDataMapper;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;

class PaymentSystemFactory
{
  protected $dbConnection;

  protected $paymentSystemTypeDataMapper;

  public function __construct(DbConnectionInterface $connection)
  {
    $this->dbConnection = $connection;
    $this->paymentSystemTypeDataMapper = new PaymentSystemTypeDataMapper($this->dbConnection);
  }

  public function createByTypeId(int $paymentSystemTypeId, array $customFieldValues): PaymentSystem
  {
    $paymentSystemType = $this->paymentSystemTypeDataMapper->getById($paymentSystemTypeId);
    $fieldListArray = $paymentSystemType->fieldList()->getArray();

    $paymentSystem = new PaymentSystem();
    $paymentSystem->setName($paymentSystemType->getName());
    $paymentSystem->setDescription($paymentSystemType->getDescription());
    $paymentSystem->setActive($paymentSystemType->isActive());
    $paymentSystem->setTypeId($paymentSystemType->getId());

    array_walk($fieldListArray, function (FieldSchema $fieldSchema) use ($paymentSystem, $customFieldValues) {
      $field = clone $fieldSchema;

      $value = isset($customFieldValues[$fieldSchema->getName()]) ? $customFieldValues[$fieldSchema->getName()] : null;
      $field->setValue($value);

      $paymentSystem->fieldList()->append($field);
    });

    return $paymentSystem;
  }
}