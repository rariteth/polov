<?php
Yii::import('frontend.models.product.components.OfferSorter');
/**
 * Class OfferBehavior
 * @property Product $owner
 */
class OfferBehavior extends SActiveRecordBehavior
{
  protected $offers;

  protected $presetOffer;

  /**
   * @param bool $filterNotAvailable
   *
   * @return array|ProductOffer[]
   */
  public function getOffers($filterNotAvailable = true)
  {
    if( is_null($this->offers) )
    {
      $this->setOffers($this->owner->offerRelations);
    }

    if( !$filterNotAvailable )
      return $this->offers;

    return array_filter($this->offers, function(ProductOffer $value){
      return $value->isAvailable();
    });
  }

  /**
   * @param bool $filterNotAvailable
   * @param null $parameterKey
   *
   * @return array
   */
  public function getOffersWithParameter($filterNotAvailable = true, $parameterKey = null)
  {
    $array = array_filter($this->getOffers($filterNotAvailable), function (ProductOffer $offer) use($parameterKey) {
      return $parameterKey ? $offer->getParameterByKey($parameterKey) : $offer->getParameter();
    });

    return $this->strictArrayKeys($array);
  }

  public function getOffersGroupedByPrams($filterNotAvailable = true)
  {
    $offers = $this->getOffersWithParameter($filterNotAvailable);
    $grouped = [];

    array_walk($offers, function (ProductOffer $offer) use(&$grouped) {
      $parameters = $offer->getParameters();
      array_walk($parameters, function (ParameterDto $parameter) use(&$grouped, $offer) {
        $grouped[$parameter->name][$parameter->value][$offer->id] = $offer;
      });
    });

/*    array_walk($grouped, function (&$list) {
      ksort($list);
    });*/

    return $grouped;
  }

  public function getSortedOffersWithParameter($filterNotAvailable = true)
  {
    $grouped = $this->getOffersGroupedByPrams($filterNotAvailable);
    $sorted = [];
    array_walk_recursive($grouped,function ($item) use(&$sorted){
      $sorted[$item->id] = $item;
    });

    return $this->strictArrayKeys($sorted);
  }

  protected function strictArrayKeys($array)
  {
    return !empty($array) ? array_combine(range(0, count($array) -1), $array) : $array;
  }

  public function setOffers($offers)
  {
    $sorter = new OfferSorter();
    $sorter->sortByPosition($offers);

    $this->offers = $offers;

    foreach($this->offers as $offer)
    {
      $offer->setProduct($this->owner);
    }
  }

  public function setPresetOfferById($offerId)
  {
    $offers = array_filter($this->getOffers(), function (ProductOffer $offer) use($offerId) {
      return $offer->id == $offerId;
    });

    if($offers)
      $this->setPresetOffer(Arr::reset($offers));
  }

  public function setPresetOffer(ProductOffer $offer)
  {
    $this->presetOffer = $offer;
  }
  
  public function getPresetOffer()
  {
    return $this->presetOffer;
  }
  
  /**
   * @return ProductOffer
   */
  public function getSomeOffer()
  {
    if( !is_null($this->presetOffer) )
      return $this->presetOffer;

    $offers = $this->getOffers(false);
    uasort($offers, SortingHelper::sortBy(['dump' => SortingHelper::DESC, 'position' => SortingHelper::ASC, 'price' => SortingHelper::ASC]));

    if( !empty($offers) )
      return Arr::reset($offers);

    $defaultOffer = new DefaultProductOffer();
    $defaultOffer->configure($this->owner);

    return $defaultOffer;
  }

  public function isSetOffers($filterNotAvailable = true)
  {
    return count($this->getOffers($filterNotAvailable)) > 0;
  }

  public function isMoreOneOffer($filterNotAvailable = true)
  {
    return count($this->getOffers($filterNotAvailable)) > 1;
  }

  /**
   * @return ProductOffer|null|Product
   */
  public function getBasketObject()
  {
    if( $offer = $this->getSomeOffer() )
      return $offer;

    return $this->owner;
  }

  public function getBasketObjectJson()
  {
    if( $offer = $this->getSomeOffer() )
      return json_encode($offer);

    return json_encode([
      'id' => $this->owner->id,
      //'type' => Utils::toSnakeCase(get_class($this->owner)),
      'basketData' => Yii::app()->controller->basket->ui->prepareInputData($this->owner, true),
      'price' => $this->owner->getPrice(),
      'oldPrice' => $this->owner->getPriceOld()
    ]);
  }
}