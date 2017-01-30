<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ActivizmProductDataProvider extends BaseExportDataProvider
{
  public function getData()
  {
    foreach($this->iterator as $item)
    {
      if( !$this->isAvailable($item) )
        continue;

      $xmlElement = call_user_func_array($this->offerHandler, ['data' => $item, 'storage' => $this->storage]);
      if($xmlElement !== false)
        yield $xmlElement;
    }
  }

  /**
   * Проверяем наличие на Главном складе и Орджоникидзе
   * @param $item
   *
   * @return bool
   */
  public function isAvailable($item)
  {
    $productId = $item['id'];

    if( !isset($this->storage['remainders'], $this->storage['remainders'][$productId]) )
      return false;

    foreach($this->storage['remainders'][$productId] as $offer)
    {
      foreach($offer as $warehouseData)
      {
        if( !in_array($warehouseData['warehouse_id'], [Warehouse::SYNC_ID_ORDZHONIKIDZE, Warehouse::SYNC_ID_MAIN_SP])  )
          continue;

        if( intval($warehouseData['amount']) > 0 )
          return true;
      }
    }

    return false;
  }
}