<?php
namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;
use argilla\core\jsonLd\interfaces\OfferInterface;

class Offer extends JsonLdElement implements JsonLdElementInterface, OfferInterface
{
  /** @link https://schema.org/ItemAvailability  */
  const AVAILABLE = 'http://schema.org/InStock';

  const NOT_AVAILABLE = 'http://schema.org/OutOfStock';

  const ITEM_CONDITION = 'http://schema.org/NewCondition';

  protected $requiredProperties = ['availability', 'price', 'priceCurrency'];

  protected $url;

  protected $priceCurrency = 'RUB';

  protected $price;

  protected $priceValidUntil;

  protected $itemOffered;

  protected $itemCondition;

  protected $availability;

  protected $seller;

  /**
   * @param string $priceCurrency
   *
   * @return Offer
   */
  public function setPriceCurrency(string $priceCurrency): Offer
  {
    $this->priceCurrency = $priceCurrency;

    return $this;
  }

  /**
   * @param mixed $price
   *
   * @return Offer
   */
  public function setPrice($price)
  {
    $this->price = $price;

    return $this;
  }

  /**
   * @param mixed $availability
   *
   * @return Offer
   */
  public function setAvailability($availability)
  {
    $this->availability = $availability;

    return $this;
  }

  /**
   * @param mixed $url
   *
   * @return Offer
   */
  public function setUrl($url)
  {
    $this->url = $url;

    return $this;
  }

  /**
   * @param mixed $priceValidUntil
   *
   * @return Offer
   */
  public function setPriceValidUntil(\DateTime $priceValidUntil)
  {
    $this->priceValidUntil = $priceValidUntil->format(\DateTime::ATOM);

    return $this;
  }


  public function setItemCondition($itemCondition)
  {
    $this->itemCondition = $itemCondition;

    return $this;
  }


  public function setSeller($seller)
  {
    $this->seller = $seller;

    return $this;
  }

}