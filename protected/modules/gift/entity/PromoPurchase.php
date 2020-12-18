<?php
namespace argilla\modules\gift\entity;

class PromoPurchase
{
  protected $id;

  protected $quantity;

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   */
  public function setId($id): void
  {
    $this->id = $id;
  }

  /**
   * @return mixed
   */
  public function getQuantity()
  {
    return $this->quantity;
  }

  /**
   * @param mixed $quantity
   */
  public function setQuantity($quantity): void
  {
    $this->quantity = $quantity;
  }
}