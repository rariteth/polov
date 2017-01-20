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
    $sizes = [];
    foreach($offers as $key => $offer)
    {
      if( !($param = $offer->getParameter(ProductParameterName::OFFER_SIZE_ID)) )
        $param = ['position' => null];

      $sizes[$key] = $param;
    }

    uasort($sizes, SortingHelper::sortByPosition(SortingHelper::ASC));

    $sorted = [];
    foreach($sizes as $key => $size)
    {
      $sorted[] = $offers[$key];
    }

    return $sorted;
  }
}