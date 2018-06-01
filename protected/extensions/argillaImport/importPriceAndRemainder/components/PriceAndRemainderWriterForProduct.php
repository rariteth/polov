<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PriceAndRemainderWriterForProduct extends AbstractWriter
{
  /**
   * @var RemainderWriter
   */
  protected $remainderWriter;

  /**
   * @var ProductUpdater
   */
  protected $productUpdater;

  public function init()
  {
    $this->remainderWriter = new RemainderWriter($this->logger);
    $this->productUpdater = new ProductUpdater($this->logger);
    $this->productUpdater->setConfig($this->config);
  }

  public function prepareData(array $data)
  {
    $productIdList = [];
    foreach($data as $item)
    {
      $productId = Arr::get(Arr::get($item, 'offer', []), 'id');
      $productIdList[$productId] = $productId;
    }

    return $data;
  }

  public function writeItem(array $itemData)
  {
    if( $offerData = Arr::get($itemData, 'offer') )
    {
      $productId = Arr::cut($offerData, 'id');
      $this->productUpdater->updateData(['product' => $offerData], ['id' => $productId]);
      //$this->productUpdater->update($productId, [$offerData]);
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
    {
      $this->remainderWriter->setWarehouses($itemData['warehouses']);
    }

    $this->remainderWriter->refreshRemainders($itemData['remainders']);
  }
}