<?php

namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;
use argilla\core\jsonLd\JsonLdElement;

/**
 * Class Address
 * @link https://ruschema.org/PostalAddress
 */
class PostalAddress extends JsonLdElement implements JsonLdElementInterface
{
  protected $addressCountry = 'RU';

  protected $addressLocality;

  protected $addressRegion;

  protected $postalCode;

  protected $streetAddress;

  /**
   * @param mixed $addressCountry
   *
   * @return PostalAddress
   */
  public function setAddressCountry($addressCountry)
  {
    $this->addressCountry = $addressCountry;

    return $this;
  }

  /**
   * @param mixed $addressRegion
   *
   * @return PostalAddress
   */
  public function setAddressRegion($addressRegion)
  {
    $this->addressRegion = $addressRegion;

    return $this;
  }

  /**
   * @param mixed $postalCode
   *
   * @return PostalAddress
   */
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;

    return $this;
  }

  /**
   * @param mixed $streetAddress
   *
   * @return PostalAddress
   */
  public function setStreetAddress($streetAddress)
  {
    $this->streetAddress = $streetAddress;

    return $this;
  }

  /**
   * @param mixed $addressLocality
   *
   * @return PostalAddress
   */
  public function setAddressLocality($addressLocality)
  {
    $this->addressLocality = $addressLocality;

    return $this;
  }


}