<?php
namespace argilla\ext\retailCrm\components;
use argilla\core\buffer\InterfaceBuffer;
use argilla\ext\retailCrm\components\api\elements\RertailCrmStoreOffer;

/**
 * Class SmartBufferManager
 * Список буферов с проверкой уникальности externalId
 * Нужен для оптимальной отправки данных в reatilCRm
 */
class SmartBufferManager implements InterfaceBuffer
{
  /**
   * @var SmartBuffer[]
   */
  protected $bufferList;

  protected $externalIdList;

  public function __construct($maxSize)
  {
    $this->bufferList[] = new SmartBuffer($maxSize);
    $this->bufferList[] = new SmartBuffer($maxSize);
  }

  /**
   * Разбавает данные на 2 буфера с учетом уникальности externalId
   * Если элемет не был добавлен ни в один буфер, то буферы освобождаются и элемент добавлятеся
   * @param RertailCrmStoreOffer $data
   */
  public function add($data)
  {
    $added = false;
    foreach($this->bufferList as $id => $buffer)
    {
      $result = array_filter($buffer->getData(), function(RertailCrmStoreOffer $item) use($data) {
        return $item->getExternalId() == $data->getExternalId();
      });

      if( !empty($result) )
        continue;

      $buffer->add($data);
      $added = true;
      break;
    }

    if( !$added )
    {
      $this->raiseEventOnFull();
      $this->add($data);
    }
  }

  public function setOnFullEventHandler($callback, $callbackParameters = [])
  {
    foreach($this->bufferList as $buffer)
    {
       $buffer->setOnFullEventHandler($callback, $callbackParameters);
    }
  }

  public function raiseEventOnFull()
  {
    foreach($this->bufferList as $buffer)
    {
      $buffer->raiseEventOnFull();
    }
  }
}