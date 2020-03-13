<?php

namespace argilla\modules\paymentSystem\repository;

use argilla\core\db\dbConnectionBridge\DbConnectionInterface;
use argilla\modules\paymentSystem\dataMapper\MerchantDataMapper;
use argilla\modules\paymentSystem\dataMapper\PaymentSystemDataMapper;
use argilla\modules\paymentSystem\entity\Merchant;
use argilla\modules\paymentSystem\value\FieldSchema;
use argilla\modules\remainder\components\DealerDataMapper;

class MerchantRepository
{
  private $dbConnection;

  private $dataMapper;

  private $dealerMapper;

  public function __construct(DbConnectionInterface $dbConnection)
  {
    $this->dbConnection = $dbConnection;
    $this->dataMapper = new MerchantDataMapper($this->dbConnection);
    $this->dealerMapper = new DealerDataMapper();
  }

  public function save(Merchant $merchant)
  {
    $this->dataMapper->insert($merchant);

    $paymentSystemDataMapper = new PaymentSystemDataMapper($this->dbConnection);
    foreach($merchant->getPaymentSystemsList() as $paymentSystem)
    {
      $valueList = array_map(function (FieldSchema $fieldSchema) {
        return $fieldSchema->getValue();
      },
        $paymentSystem->fieldList()->getArray());

      $paymentSystemDataMapper->save($merchant->getId(), $paymentSystem->getTypeId(), $valueList);
    }
  }

  public function getById(int $id): ?Merchant
  {
    $merchant = $this->dataMapper->findByPk($id);

    if( !$merchant )
      return null;

    $this->setOtherData($merchant);

    return $merchant;
  }

  public function getAllByCode(string $code): array
  {
    $merchantList = $this->dataMapper->findAllByCode($code);

    if( !$merchantList )
      return [];

    foreach($merchantList as $merchant)
    {
      $this->setOtherData($merchant);
    }

    return $merchantList;
  }

  private function setOtherData(Merchant $merchant)
  {
    $paymentSystemDataMapper = new PaymentSystemDataMapper($this->dbConnection);
    $paymentSystemList = $paymentSystemDataMapper->getAllByMerchantId($merchant->getId());

    $merchant->setPaymentSystemsList($paymentSystemList);

    $this->setDealer($merchant);
  }

  private function setDealer(Merchant $merchant)
  {
    if( empty($code = $merchant->getCode()) )
      return;

    if( !($dealer = $this->dealerMapper->findOneByCode($code)) )
      return;

    $merchant->setDealer($dealer);
  }
}