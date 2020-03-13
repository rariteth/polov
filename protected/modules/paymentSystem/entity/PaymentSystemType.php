<?php
namespace argilla\modules\paymentSystem\entity;

use argilla\modules\paymentSystem\abstracts\AbstractPaymentSystem;

class PaymentSystemType extends AbstractPaymentSystem
{
  private $id;

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   *
   * @return PaymentSystemType
   */
  public function setId($id)
  {
    $this->id = $id;

    return $this;
  }
}