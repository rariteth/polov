<?php

namespace argilla\modules\remainder\components;


use argilla\modules\remainder\components\entity\Dealer;

class DealerRepository
{
  private $dealerDataMapper;

  public function __construct()
  {
    $this->dealerDataMapper = new DealerDataMapper();
  }

  public function getById($id): ?Dealer
  {
    $dealer = $this->dealerDataMapper->findOneById($id);

    return $dealer;
  }

  public function getByCode($code)
  {
    $dealer = $this->dealerDataMapper->findOneByCode($code);

    return $dealer;
  }
}