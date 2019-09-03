<?php
namespace argilla\core\jsonLd;

use argilla\core\jsonLd\interfaces\JsonLdElementInterface;
use argilla\core\jsonLd\interfaces\OfferInterface;

/**
 * Class AggregateOffer
 * @link https://developers.google.com/search/docs/data-types/product?hl=ru
 */
class AggregateOffer extends JsonLdElement implements JsonLdElementInterface, OfferInterface
{
  protected $requiredProperties = [
    'lowPrice', 'priceCurrency'
  ];

  protected $lowPrice;

  protected $priceCurrency = 'RUB';

  protected $highPrice;

  protected $offerCount;

  /**
   * @param mixed $lowPrice
   *
   * @return AggregateOffer
   */
  public function setLowPrice($lowPrice)
  {
    $this->lowPrice = $lowPrice;

    return $this;
  }

  /**
   * @param mixed $priceCurrency
   * @link https://en.wikipedia.org/wiki/ISO_4217
   * @return AggregateOffer
   */
  public function setPriceCurrency($priceCurrency)
  {
    $this->priceCurrency = $priceCurrency;

    return $this;
  }

  /**
   * @param mixed $highPrice
   *
   * @return AggregateOffer
   */
  public function setHighPrice($highPrice)
  {
    $this->highPrice = $highPrice;

    return $this;
  }

  /**
   * @param mixed $offerCount
   *
   * @return AggregateOffer
   */
  public function setOfferCount($offerCount)
  {
    $this->offerCount = $offerCount;

    return $this;
  }
}