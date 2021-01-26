<?php

namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;

/**
 * Class Organization
 * @link https://ruschema.org/Organization
 */
class Organization extends JsonLdElement implements JsonLdElementInterface
{
  protected $requiredProperties = ['telephone'];

  protected $name;

  protected $address;

  protected $telephone;

  protected $sameAs;

  protected $email;

  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  public function setAddress($address)
  {
    $this->address = $address;

    return $this;
  }

  /**
   * @param mixed $telephone
   *
   * @return Organization
   */
  public function addTelephone($telephone)
  {
    $this->telephone[] = $telephone;

    return $this;
  }

  /**
   * @param mixed $sameAs
   *
   * @return Organization
   */
  public function addSameAs($sameAs)
  {
    $this->sameAs[] = $sameAs;

    return $this;
  }

  /**
   * @param mixed $email
   *
   * @return Organization
   */
  public function addEmail($email)
  {
    $this->email[] = $email;

    return $this;
  }


}