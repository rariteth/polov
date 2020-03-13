<?php

namespace argilla\modules\paymentSystem\dataMapper;

use argilla\core\db\dbConnectionBridge\DbConnectionInterface;
use argilla\modules\paymentSystem\entity\Merchant;

class MerchantDataMapper
{
  private $dao;

  private $dbConnection;

  public function __construct(DbConnectionInterface $connection)
  {
    $this->dao = new \DaoCommon('{{merchant}}', $connection->getDbConnection());
    $this->dbConnection = $connection;
  }

  public function insert(Merchant $merchant)
  {
    $data = [
      'name' => $merchant->getName(),
      'description' => $merchant->getDescription(),
      'code' => $merchant->getCode()
    ];

    $id = $this->dao->insert($data);

    if( $id )
      $merchant->setId($id);
  }

  public function findByPk($pk)
  {
    $data = $this->dao->getOne(['id' => $pk]);

    if( !$data )
      return null;

    return $this->hydrate($data);
  }

  public function findAllByCode(string $code): array
  {
    $data = $this->dao->getAll(['code' => $code]);
    if( !$data )
      return [];

    $merchantList = [];
    foreach($data as $itemData)
    {
      $merchant = $this->hydrate($itemData);
      $merchantList[$merchant->getId()] = $merchant;
    }

    return $merchantList;
  }

  private function hydrate(array $itemData): Merchant
  {
    $merchant = new Merchant();
    $merchant->setId($itemData['id']);
    $merchant->setName($itemData['name']);
    $merchant->setDescription($itemData['description']);
    $merchant->setCode($itemData['code']);

    return $merchant;
  }
}