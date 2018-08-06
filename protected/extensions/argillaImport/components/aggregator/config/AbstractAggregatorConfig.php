<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\core\buffer\Buffer;

abstract class AbstractAggregatorConfig implements InterfaceAggregatorConfig
{
  protected $bufferSize = 1000;

  /**
   * @var ConfigAttributeList[]
   */
  protected $configAttributesList;

  protected $groupBy;

  public function setBufferSize($bufferSize)
  {
    $this->bufferSize = $bufferSize;
  }

  public function getBufferSize()
  {
    return $this->bufferSize;
  }

  public function setGroutIndex($groupBy)
  {
    $this->groupBy  = $groupBy;
  }

  public function getGroupBy()
  {
    return $this->groupBy;
  }

  /**
   * @return InterfaceBuffer
   */
  public function createBuffer()
  {
    return new Buffer($this->bufferSize);
  }

  /**
   * @param $attributeSectionName
   *
   * @return ConfigAttributeList
   */
  public function getAttributes($attributeSectionName)
  {
    if( !isset($this->configAttributesList[$attributeSectionName]) )
      throw new RuntimeException("Список кофигурационных атрибутов не найден для ".$attributeSectionName);

    return $this->configAttributesList[$attributeSectionName];
  }

  /**
   * @param string $attributeSectionName
   * @param array $configAttributes
   */
  public function setAttributes($attributeSectionName, $configAttributes)
  {
    $this->createIfEmptyAttributesList($attributeSectionName);

    $this->configAttributesList[$attributeSectionName]->setConfigAttributes($configAttributes);
  }

  public function addAttribute($attributeSectionName, $configAttribute)
  {
    $this->createIfEmptyAttributesList($attributeSectionName);

    $this->configAttributesList[$attributeSectionName]->addConfigAttribute($configAttribute);
  }

  private function createIfEmptyAttributesList($attributeSectionName)
  {
    if( !isset($this->configAttributesList[$attributeSectionName]) )
      $this->configAttributesList[$attributeSectionName] = new ConfigAttributeList();
  }
}