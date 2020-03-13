<?php
namespace argilla\modules\paymentSystem\entity;

use argilla\modules\paymentSystem\abstracts\PaymentSystemInterface;
use argilla\modules\paymentSystem\value\PaymentSystem;
use argilla\modules\remainder\components\entity\Dealer;

class Merchant
{
  private $id;

  private $name;

  private $description;

  private $code;

  private $paymentSystemsList = [];

  private $dealer;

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
   * @return Merchant
   */
  public function setId($id)
  {
    $this->id = $id;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param mixed $name
   *
   * @return Merchant
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getDescription()
  {
    return $this->description;
  }

  /**
   * @param mixed $description
   *
   * @return Merchant
   */
  public function setDescription($description)
  {
    $this->description = $description;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getCode()
  {
    return $this->code;
  }

  /**
   * @param mixed $code
   *
   * @return Merchant
   */
  public function setCode($code)
  {
    $this->code = $code;

    return $this;
  }

  /**
   * @return PaymentSystem[]
   */
  public function getPaymentSystemsList()
  {
    return $this->paymentSystemsList;
  }

  public function getPaymentSystemByTypeId($paymentSystemTypeId): ?PaymentSystemInterface
  {
    $paymentSystemList = array_filter($this->getPaymentSystemsList(), function (PaymentSystemInterface $paymentSystem) use ($paymentSystemTypeId) {
      return $paymentSystem->getTypeId() == $paymentSystemTypeId;
    });

    return !empty($paymentSystemList) ? reset($paymentSystemList) : null;
  }

  /**
   * @param mixed $paymentSystemsList
   *
   * @return Merchant
   */
  public function setPaymentSystemsList($paymentSystemsList)
  {
    $this->paymentSystemsList = $paymentSystemsList;

    return $this;
  }

  public function getDealer(): ?Dealer
  {
    return $this->dealer;
  }

  public function setDealer(Dealer $dealer): self
  {
    $this->dealer = $dealer;

    return $this;
  }
}