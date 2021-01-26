<?php

namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;

class LocalBusiness extends Organization implements JsonLdElementInterface
{
  protected $requiredProperties = ['telephone', 'image'];

  protected $image;

  protected $openingHours;

  protected $priceRange;

  /**
   * @param mixed $image
   *
   * @return LocalBusiness
   */
  public function setImage($image)
  {
    $this->image = $image;

    return $this;
  }


  /**
   * @param mixed $openingHours
   *
   * @return LocalBusiness
   */
  public function addOpeningHours($openingHours)
  {
    $this->openingHours[] = $openingHours;

    return $this;
  }

  /**
   * @param mixed $priceRange
   *
   * @return LocalBusiness
   */
  public function setPriceRange($priceRange)
  {
    $this->priceRange = $priceRange;

    return $this;
  }
}