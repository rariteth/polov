<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferSorter
{
  /**
   * @param ProductOffer[] $offers
   * @return ProductOffer[]
   */
  public function sortBySize(array $offers)
  {
    $sizesData = [];
    foreach($offers as $key => $offer)
    {
      $sizesData[$key] = $this->getSizeParamData($offer);
    }

    uasort($sizesData, SortingHelper::sortByPosition(SortingHelper::ASC));

    $sorted = [];
    foreach($sizesData as $key => $size)
    {
      $sorted[] = $offers[$key];
    }

    return $sorted;
  }

  private function getSizeParamData(ProductOffer $offer)
  {
    $sizeParamIdList = [ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER, ProductOfferParam::SIZE_UNIVERSAL_ACTIVE_REST, ProductOfferParam::SIZE_UNIVERSAL_CLOTHES_AND_REST];

    foreach($sizeParamIdList as $sizeParamId)
    {
      if( $paramData = $offer->getParameter($sizeParamId) )
        return $paramData;
    }

    return ['position' => null];
  }
}