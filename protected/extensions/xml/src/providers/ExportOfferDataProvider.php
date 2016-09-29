<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class ExportOfferDataProvider extends BaseExportDataProvider
{
  public function getData()
  {
    foreach($this->iterator as $product)
    {
      $offers = Arr::getValue($this->storage, ['offers', $product['id']], []);
      foreach($offers as $offer)
      {
        $xmlElement = call_user_func_array($this->offerHandler, [$offer, $product, $this->storage]);
        if($xmlElement !== false)
          yield $xmlElement;
      }
    }
  }
}