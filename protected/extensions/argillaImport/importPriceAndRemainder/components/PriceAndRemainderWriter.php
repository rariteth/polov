<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class PriceAndRemainderWriter extends AbstractWriter
{
  public $updateOnlyChanged = true;

  /**
   * @var RemainderWriter
   */
  protected $remainderWriter;

  /**
   * @var ProductUpdater
   */
  protected $productUpdater;

  /**
   * @var Buffer
   */
  protected $retailCrmBuffer;

  public function init()
  {
    $this->remainderWriter = new RemainderWriter($this->logger);
    $this->productUpdater = new ProductUpdater($this->logger);
    $this->productUpdater->setConfig($this->config);

    $this->retailCrmBuffer = new Buffer(240);
    $this->retailCrmBuffer->setOnFullEventHandler(function($data) {
      if( empty($data) )
        return;
      $retailCrmApi = new \argilla\ext\retailCrm\components\api\RetailCrmApi();
      $retailCrmApi->updateRemainders($data);
    });
  }

  public function prepareData(array $data)
  {
    return $data;
  }

  public function writeItem(array $itemData)
  {
    if( $this->updateOnlyChanged && !$itemData['changed'] )
      return;

    if( !empty($itemData['retailCrmOffer']) )
      $this->retailCrmBuffer->add($itemData['retailCrmOffer']);

    $this->productUpdater->updateData($itemData, Arr::get($itemData, 'productOld'));
    //$this->refreshRemainders($itemData);
  }

  public function report()
  {
    $this->retailCrmBuffer->raiseEventOnFull();
  }

  protected function refreshRemainders(array $itemData)
  {
    if( empty($itemData['remainders']) )
      return;

    //$this->remainderWriter->setWarehouses($itemData['warehouses']);
    $this->remainderWriter->refreshRemainders($itemData['remainders']);
  }
}