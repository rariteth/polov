<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregatorConfig implements InterfaceAggregatorConfig
{

  public $bufferSize = 1000;

  /**
   * @var ConfigAttributeList[]
   */
  protected $configAttributesList;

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