<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferSorter
{
  public $sizeParamIdList = [];

  public function sortByPosition(array &$offers)
  {
    uasort($offers, SortingHelper::sortByPosition(SortingHelper::ASC));
  }

  /**
   * @param ProductOffer[] $offers
   * @return ProductOffer[]
   */
  public function sortBySize(array &$offers)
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

    $offers = $sorted;
  }

  private function getSizeParamData(ProductOffer $offer)
  {
    foreach($this->sizeParamIdList as $sizeParamId)
    {
      if( $paramData = $offer->getParameter($sizeParamId) )
        return $paramData;
    }

    return ['position' => null];
  }
}