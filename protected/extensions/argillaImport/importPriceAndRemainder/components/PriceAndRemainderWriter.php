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
    return $data;
  }

  public function writeItem(array $itemData)
  {
    if( !$itemData['changed'] )
      return;

    $this->productUpdater->updateData($itemData, Arr::get($itemData, 'productOld'));
    //$this->refreshRemainders($itemData);
  }

  public function report()
  {
  }

  protected function refreshRemainders(array $itemData)
  {
    if( empty($itemData['remainders']) )
      return;

    //$this->remainderWriter->setWarehouses($itemData['warehouses']);
    $this->remainderWriter->refreshRemainders($itemData['remainders']);
  }
}