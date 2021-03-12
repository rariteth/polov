<?php

namespace argilla\modules\offerGenerator;

class OfferDto
{
  public $articul = '';

  public $productId;

  public $syncId = '';

  public $name = '';

  public $nameSuffix = '';

  public $price = 0;

  public $priceRaw = 0;

  public $priceOld = 0;

  public $visible;

  public $parameters = [];

  public $dump = 0;

  public function toArray(): array
  {
    $array = get_object_vars($this);
    $array['price_raw'] = floatval($array['priceRaw']);
    $array['price'] = floatval($array['price']);
    $array['price_old'] = floatval($array['priceOld']);
    $array['visible'] = intval($array['visible']);
    $array['sync_id'] = $array['syncId'];
    $array['product_id'] = $array['productId'];
    $array['name_suffix'] = $array['nameSuffix'];
    $array['update_at'] = (new \DateTime())->format('Y-m-d H:i:s');

    unset($array['parameters'], $array['syncId'], $array['productId'], $array['nameSuffix']);
    //unset($array['parameters'], $array['priceOld'], $array['syncId'], $array['productId'], $array['nameSuffix']);

    return $array;
  }

  public function compare(OfferDto $offer): bool
  {
    $current = $this->toArray();
    $compared = $offer->toArray();

    unset($current['update_at'], $compared['update_at'], $current['parameters'], $compared['parameters']);

    return empty(array_diff_assoc($current, $compared));
  }

  public static function createFromArray(array $array): OfferDto
  {
    $offer = new static();
    $offer->syncId = $array['sync_id'];
    $offer->priceRaw = $array['price_raw'];
    $offer->price = $array['price'];
    $offer->priceOld = $array['price_old'];
    $offer->name = $array['name'];
    $offer->nameSuffix = $array['name_suffix'];
    $offer->visible = $array['visible'];
    $offer->articul = $array['articul'];
    $offer->productId = $array['product_id'];
    $offer->dump = $array['dump'];

    return $offer;
  }
}