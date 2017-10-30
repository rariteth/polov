<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\set;

use argilla\ext\retailCrm\components\api\RetailCrmDataManager;

/**
 * Class RetailCrmDataManagerForSet
 * @package argilla\ext\set
 */
class RetailCrmDataManagerForSet extends RetailCrmDataManager
{
  /**
   * @param \argilla\order\domains\Product [] $products
   *
   * @return array
   */
  protected function getProductsData(array $products)
  {
    $productData = [];

    $uniqueOfferData = [];

    $index = 0;
    foreach($products as $product)
    {
      $productData[$index]['id'] = $product->getId();

      $offerData = [
        //'id' => $product->getOwnerId(),
        'xmlId' => $product->getGuid(),
        'externalId' => $product->getOwnerId()
      ];

      // RetailСrm не добоаляет одинаковые продукты, поэтому так
      $offerDataKey = serialize($offerData);
      if( !isset($uniqueOfferData[$offerDataKey]) )
      {
        $productData[$index]['offer'] = $offerData;
        $uniqueOfferData[$offerDataKey] = $offerDataKey;
      }

      $productData[$index]['initialPrice'] = round($product->getPrice() - $product->getDiscount());
      //$productData[$index]['discountManualAmount'] = $product->getDiscount();
      $productData[$index]['quantity'] = $product->getCount();
      $productData[$index]['productName'] = $product->getName();
      $productData[$index]['properties'] = [];
      $this->setParameters($productData[$index]['properties'], $product);
      $this->setOptions($productData, $index, $product);

      $index++;
    }

    return $productData;
  }
}