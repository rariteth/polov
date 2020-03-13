<?php

namespace argilla\modules\paymentSystem\dataMapper;

use argilla\core\db\dbConnectionBridge\DbConnectionInterface;
use argilla\modules\paymentSystem\entity\PaymentSystemType;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\paymentSystem\value\PaymentSystem;

class PaymentSystemTypeDataMapper
{
  private $dao;

  public function __construct(DbConnectionInterface $connection)
  {
    $this->dao = new \DaoCommon('{{payment_system_type}}', $connection->getDbConnection());
  }

  public function save(PaymentSystemType $paymentSystemType)
  {
    if( !$paymentSystemType->getId() )
      $this->insert($paymentSystemType);
    else
      $this->update($paymentSystemType);
  }

  /**
   * @param array $idList
   *
   * @return PaymentSystemType[]
   */
  public function getAll($idList = [])
  {
    $condition = empty($idList) ? [] : ['id' => $idList];
    $data = $this->dao->getAll($condition);

    return array_map(function (array $datum) {
      return $this->dataToObj($datum);
    }, $data);
  }

  public function getById($id): ?PaymentSystemType
  {
    $paymentSystemTypeList = $this->getAll([$id]);

    return empty($paymentSystemTypeList) ? null : reset($paymentSystemTypeList);
  }

  public function getByName($name): ?PaymentSystemType
  {
    $data = $this->dao->getOne(['name' => $name]);

    return $this->dataToObj($data);
  }

  private function insert(PaymentSystemType $paymentSystemType)
  {
    $this->dao->insert($this->objToData($paymentSystemType));
  }

  protected function update(PaymentSystemType $paymentSystemType)
  {
    $this->dao->update(['id' => $paymentSystemType->getId()], $this->objToData($paymentSystemType));
  }

  private function objToData(PaymentSystemType $paymentSystemType)
  {
    return [
      'name' => $paymentSystemType->getName(),
      'active' => $paymentSystemType->isActive(),
      'description' => $paymentSystemType->getDescription(),
      'factory_class' => $paymentSystemType->getFactoryClass(),
      'custom_fields_schema' => json_encode($paymentSystemType->fieldList())
    ];
  }

  protected function dataToObj(array $datum): PaymentSystemType
  {
    $paymentSystemType = (new PaymentSystemType())
      ->setId($datum['id'])
      ->setName($datum['name'])
      ->setActive($datum['active'])
      ->setDescription($datum['description'])
      ->setFactoryClass($datum['factory_class']);

    $fieldsSchema = json_decode($datum['custom_fields_schema'], true);

    foreach($fieldsSchema as $fieldSchema)
      $paymentSystemType->fieldList()->append(FieldSchema::createFromArray($fieldSchema));

    return $paymentSystemType;
  }
}