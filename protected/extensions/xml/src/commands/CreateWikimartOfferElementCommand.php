<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateWikimartOfferElementCommand
{

  public static function create($offer, $product)
  {
    $productArr = array_merge($product, [
      'id' => $offer['id'],
      'price' => $offer['price'],
      'price_old' => $offer['price_old'],
      'dump' => $offer['dump'],
      'remainders' => $product['remainders'][$offer['id']],
    ]);

    $model = new ProductViewModel($productArr);
    $element = new BaseOfferXmlElement();

    $element->setAttribute('id', $model->getId());
    $element->setAttribute('available', $model->getAvailable());
    $element->setProperty('url', $model->getUrl(['#' => $offer['id']]));
    $element->setProperty('price', $model->getPrice());

    if($offer['price_old'] > $offer['price'])
      $element->setProperty('oldprice', $model->getOldPrice());

    $element->setProperty('currencyId', $model->getCurrencyId());
    $element->setProperty('categoryId', $model->getCategoryId());
    $element->setProperty('picture', $model->getPicture());
    $element->setProperty('vendor', $model->getVendor());
    $element->setProperty('local_delivery_cost', $model->getLocalDeliveryCost())





    //$model = new ProductViewModel($product);
  }
}