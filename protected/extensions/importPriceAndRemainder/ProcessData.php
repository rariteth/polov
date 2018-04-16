<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;
use \argilla\ext\retailCrm\components\api\elements\RertailCrmStoreRemainder;

Yii::import('frontend.share.helpers.WineHelper');
Yii::import('frontend.models.product.ProductDump');

class ProcessData
{
  public function run($product, $prices, $remainders, $providers)
  {
    $oldData = [
      'id' => $product['id'],
      'sync_id' => $product['sync_id'],
      'price' => $product['price'],
      // #45821 > 'price_old' => $product['price_old'],
      'dump' => $product['dump'],
      'amount_main' => $product['amount_main'],
      'amount_other' => $product['amount_other'],
      'margin' => $product['margin'],
    ];

    $newData = $oldData;

    if( $priceData = Arr::get($prices, $product['sync_id']) )
    {
      if( floatval($priceData['price_manual']) > 0 )
      {
        $newData['price'] = $priceData['price_manual'];
      }
      else if( floatval($priceData['price']) > 0 )
      {
        $newData['price'] = $priceData['price'];
      }

      // #45821 > $newData['price_old'] = $priceData['price_old'];
    }

    $productRemainder = Arr::get($remainders, $product['id'], []);

    $this->setAvailableData($newData, $productRemainder, $providers);

    $changed = $this->isChanged($oldData, $newData);

    return [
      'product' => $newData,
      'changed' => $changed,
      'retailCrmOffer' => $this->createRetailCrmOffer($newData, $productRemainder)
    ];
  }

  protected function isChanged($oldData, $newData)
  {
    $price = Arr::get($newData, 'price');
    if( !is_null($price) )
    {
      if( floatval($price) !== floatval($oldData['price']) )
        return true;
    }

    $priceOld = Arr::get($newData, 'price_old');
    if( !is_null($priceOld) )
    {
      if( floatval($priceOld) !== floatval($oldData['price_old']) )
        return true;
    }

    $dump = Arr::get($newData, 'dump');
    if( !is_null($dump) )
    {
      if( intval($dump) !== intval($oldData['dump']) )
        return true;
    }

    $amountMain = Arr::get($newData, 'amount_main');
    if( !is_null($amountMain) )
    {
      if( intval($amountMain) !== intval($oldData['amount_main']) )
        return true;
    }

    $amountOther = Arr::get($newData, 'amount_other');
    if( !is_null($amountOther) )
    {
      if( intval($amountOther) !== intval($oldData['amount_other']) )
        return true;
    }

    $margin = Arr::get($newData, 'margin');
    if( !is_null($margin) )
    {
      if( intval($margin) !== intval($oldData['margin']) )
        return true;
    }

    return false;
  }

  protected function getRemaindersDataRemainders($remainders, $providers)
  {
    $mainAmount = null;
    $otherAmount = null;
    $minMargin = null;
    $providersInfo = [];

    foreach($remainders as $providerId => $count)
    {
      if( $info = Arr::get($providers, $providerId) )
      {
        if( $info['site_visible'] != "1" )
          continue;

        if( $count < 0 )
          continue;


        $providersInfo[$providerId] = $info['name'];

        if( !empty($info['delivery_day']) )
          $providersInfo[$providerId] .= ' ('.$info['delivery_day'].')';

        if( is_null($minMargin) )
          $minMargin = $info['criterion'];
        else
          $minMargin = min($minMargin, $info['criterion']);

        if( $providerId == WineHelper::MAIN_WAREHOUSE_ID )
          $mainAmount += $count;
        else
          $otherAmount += $count;
      }
    }

    $providersInfoString = implode(', ', $providersInfo);

    return [$mainAmount, $otherAmount, $minMargin, $providersInfoString];
  }

  protected function setAvailableData(&$newData, $remainders, $providers)
  {
    list($mainAmount, $otherAmount, $minMargin, $providersInfoString) = $this->getRemaindersDataRemainders($remainders, $providers);

    if( !is_null($minMargin) )
      $newData['margin'] = $minMargin;

    $newData['provider_info'] = $providersInfoString;
    $newData['amount_main'] = (int)$mainAmount;
    $newData['amount_other'] = (int)$otherAmount;

    if( $mainAmount > 0 )
      $newData['dump'] = ProductDump::AVAILABLE;
    elseif( $otherAmount !== null )
      $newData['dump'] = ProductDump::AVAILABLE_ORDER;
    else
      $newData['dump'] = ProductDump::NOT_AVAILABLE;

    if( is_null($otherAmount) )
      $newData['available_for_order'] = 0;
    else
      $newData['available_for_order'] = 1;
  }

  protected function createRetailCrmOffer($newData, $productRemainder)
  {
    if( empty($productRemainder) )
      return null;

    $offer = new RertailCrmStoreOffer();

    if( !empty($newData['sync_id']) )
    {
      $offer->setXmlId($newData['sync_id']);
    }
    else
    {
      $offer->setExternalId($newData['id']);
    }

    $store = new RertailCrmStoreRemainder();
    $store->setAvailable($newData['amount_main']);
    $store->setCode(1);
    $offer->addStore($store);

    $store = new RertailCrmStoreRemainder();
    $store->setAvailable(0);
    $store->setCode(2);
    $offer->addStore($store);


    /*    foreach($productRemainder as $warehouseId => $amount)
        {
          $warehouseId = $warehouseId > 2 ? 2 : $warehouseId;

          $store = new RertailCrmStoreRemainder();
          $store->setAvailable($amount);
          $store->setCode($warehouseId);
          $offer->addStore($store);
        }*/

    return $offer;
  }
}