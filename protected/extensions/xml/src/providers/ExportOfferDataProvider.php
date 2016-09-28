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
      $pid = $product['id'];

      $assignments = $this->getForProduct('assignments', $pid);
      $images = $this->getForProduct('images', $pid);
      $remainders = $this->getForProduct('remainders', $pid);
      $parameters = $this->getForProduct('parameters', $pid);
      $offers = $this->getForProduct('offers', $pid);

      foreach($offers as $offer)
      {
        $offerParameters = $this->getForProduct('offerParameters', $offer['id']);
        yield call_user_func_array($this->offerHandler, [$offer, $product, $assignments, $images, $remainders, $offerParameters, $parameters]);
      }
    }
  }
}