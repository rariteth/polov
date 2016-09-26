<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class ExportOfferDataProvider extends BaseExportDataProvider
{
  public function getData()
  {
    foreach($this->iterator as $item)
    {
      $pid = $item['id'];
      foreach($this->fetch as $key => $fetch)
      {
        $item[$key] = $this->getForProduct($key, $pid);
      }
      foreach($item['offers'] as $offer)
      {
        yield call_user_func_array($this->offerHandler, ['offer' => $offer, 'product' => $item]);
      }
    }

  }
}