<?php
namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;
use argilla\core\jsonLd\interfaces\OfferInterface;

class Product extends JsonLdElement implements JsonLdElementInterface
{
  protected $requiredProperties = ['image', 'name'];

  protected $name;

  protected $image = [];

  protected $offers = [];

  protected $description;

  protected $aggregateRating;

  protected $brand;

  protected $review;

  protected $sku;

  protected $aggregateOffer;

  /**
   * @param mixed $name
   *
   * @return Product
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @param mixed $image
   *
   * @return Product
   */
  public function addImage($image)
  {
    $this->image[] = $image;

    return $this;
  }

  /**
   * @param OfferInterface $offer
   *
   * @return Product
   */
  public function addOffer(OfferInterface $offer)
  {
    $this->offers[] = $offer;

    return $this;
  }

  public function addAggregateOffer(AggregateOffer $aggregateOffer)
  {
    $this->offers = $aggregateOffer;

    return $this;
  }

  /**
   * @param mixed $description
   * @param bool $stripTags
   *
   * @return Product
   */
  public function setDescription($description, $stripTags = true)
  {
    $this->description = $stripTags ? strip_tags($description) : $description;

    return $this;
  }

  /**
   * @param mixed $brand
   *
   * @return Product
   */
  public function setBrand($brand)
  {
    $this->brand = $brand;

    return $this;
  }
}