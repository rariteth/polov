<?php
namespace argilla\modules\remainder\components;

use argilla\modules\remainder\models\Warehouse;
use ProductOffer;

class Pickpoint
{
  protected $offer;

  protected $warehouse;

  protected $needWaitMovingOffer;

  public function __construct(ProductOffer $offer, Warehouse $warehouse, $needWaitMovingOffer = false)
  {
    $this->offer = $offer;
    $this->warehouse = $warehouse;
    $this->needWaitMovingOffer = $needWaitMovingOffer;
  }

  public function getOffer(): ProductOffer
  {
    return $this->offer;
  }

  public function getWarehouse(): Warehouse
  {
    return $this->warehouse;
  }

  public function needWaitMovingOffer()
  {
    return $this->needWaitMovingOffer;
  }
}