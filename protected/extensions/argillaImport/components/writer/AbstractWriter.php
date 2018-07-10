<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.base.logClass.AbstractLogClass');



abstract class AbstractWriter extends AbstractLogClass implements InterfaceWriter
{
  /**
   * @var AbstractWriterConfig
   */
  protected $config;

  protected $data;

  public function setConfig(AbstractWriterConfig $config)
  {
    $this->config = $config;
  }

  /**
   * @return AbstractWriterConfig $config
   */
  public function getConfig()
  {
    return $this->config;
  }

  final public function writeData(array $data)
  {
    $preparedData = $this->prepareData($data);

    foreach($preparedData as $item)
    {
      try
      {
        $this->writeItem($item);
      }
      catch(WarningException $e)
      {
        $this->logger->warning($e->getMessage().' uniqueAttribute = '.$item['product'][$this->config->getUniqueAttribute()]);
      }
      catch(Exception $e)
      {
        $this->logger->error($e->getMessage().' uniqueAttribute = '.$item['product'][$this->config->getUniqueAttribute()]);
      }
    }
  }

  protected abstract function prepareData(array $data);

  protected abstract function writeItem(array $itemData);
}