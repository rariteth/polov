<?php

namespace argilla\modules\remainder\components;

use argilla\modules\remainder\components\entity\Dealer;
use argilla\modules\remainder\components\entity\LogisticRule;
use argilla\modules\remainder\RemainderConfig;

class DealerDataMapper
{
  private $dao;

  public function __construct()
  {
    $this->dao = new \DaoCommon('{{dealer}}', RemainderConfig::getInstance()->getDbConnection());
  }

  public function findOneById($id)
  {
    return $this->hydrate($this->dao->getOne(['id' => $id]));
  }

  public function findOneByCode(string $code): ?Dealer
  {
    $data = $this->dao->getOne(['code' => $code]);

    if(!$data)
      return null;

    return $this->hydrate($data);
  }

  private function extract(Dealer $dealer): array
  {
    return [];
  }

  private function hydrate(array $data): ?Dealer
  {
    if( empty($data) )
      return null;

    $dealer = new Dealer();
    $dealer->setId($data['id']);
    $dealer->setName($data['name']);
    $dealer->setDescription($data['description']);
    $dealer->setCode($data['code']);
    $dealer->setLogisticRule(new LogisticRule($data['logistic_rule']));

    return $dealer;
  }
}