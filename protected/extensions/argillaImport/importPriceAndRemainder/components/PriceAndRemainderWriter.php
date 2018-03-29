<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PriceAndRemainderWriter extends AbstractWriter
{
  /**
   * @var RemainderWriter
   */
  protected $remainderWriter;

  /**
   * @var OfferUpdater
   */
  protected $offerUpdater;

  public function init()
  {
    $this->remainderWriter = new RemainderWriter($this->logger);
    $this->offerUpdater = new OfferUpdater($this->logger);
    $this->offerUpdater->setConfig($this->config);
  }

  public function prepareData(array $data)
  {
    $productIdList = [];
    foreach($data as $item)
    {
      $productId = Arr::get(Arr::get($item, 'offer', []), 'product_id');
      $productIdList[$productId] = $productId;
    }

    $this->offerUpdater->loadLegacyOffers($productIdList);

    return $data;
  }

  public function writeItem(array $itemData)
  {
    if( $offerData = Arr::get($itemData, 'offer') )
    {
      $productId = Arr::cut($offerData, 'product_id');
      $this->offerUpdater->update($productId, [$offerData]);
    }

    $this->refreshRemainders($itemData);
  }

  public function report()
  {
  }

  protected function refreshRemainders(array $itemData)
  {
    if( empty($itemData['remainders']) )
      return;

    if( !empty($itemData['warehouses']) )
      $this->remainderWriter->setWarehouses($itemData['warehouses']);

    $this->remainderWriter->refreshRemainders($itemData['remainders']);
  }
}