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
   * @var OfferWriter
   */
  protected $offerWriter;

  public function init()
  {
    $this->remainderWriter = new RemainderWriter($this->logger);
    $this->offerWriter = new OfferWriter($this->logger);
    $this->offerWriter->setConfig($this->config);
  }

  public function prepareData(array $data)
  {
    return $data;
  }

  public function writeItem(array $itemData)
  {
    if( $offerData = Arr::get($itemData, 'offer') )
    {
      $this->offerWriter->updateOffer($offerData, Arr::get($offerData, 'sync_id'));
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

    //$this->remainderWriter->setWarehouses($itemData['warehouses']);
    $this->remainderWriter->refreshRemainders($itemData['remainders']);
  }
}