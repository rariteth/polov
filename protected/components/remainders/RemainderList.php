<?php
class RemainderList
{
  public $defaultEmptyAmount = '';

  /**
   * @var array
   */
  protected $remainders;

  /**
   * @var Warehouse[]
   */
  protected $warehouses;

  /**
   * @var ProductOffer[]
   */
  protected $offers;

  public function isEmpty()
  {
    return empty($this->remainders);
  }

  public function add(Remainder $remainder)
  {
    $this->warehouses[$remainder->getWarehouse()->getId()] = $remainder->getWarehouse();
    $this->offers[$remainder->getOffer()->id] = $remainder->getOffer();
    $this->remainders[$remainder->getWarehouse()->getId()][$remainder->getOffer()->id] = $remainder;
  }

  /**
   * @return Warehouse[]
   */
  public function getWarehouses()
  {
    return $this->warehouses;
  }

  /**
   * @return ProductOffer[]
   */
  public function getOffers()
  {
    return $this->offers;
  }

  public function getAmount(Warehouse $warehouse, ProductOffer $offer)
  {
    if( $remainder = $this->getReminder($warehouse, $offer) )
    {
      return $remainder->getAmount();
    }

    return $this->defaultEmptyAmount;
  }

  /**
   * @param Warehouse $warehouse
   * @param ProductOffer $offer
   *
   * @return null|Remainder
   */
  protected function getReminder(Warehouse $warehouse, ProductOffer $offer)
  {
    return isset($this->remainders[$warehouse->getId()][$offer->id]) ? $this->remainders[$warehouse->getId()][$offer->id] : null;
  }
}