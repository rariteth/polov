<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ConfigAttributeList
{
  /**
   * @var ConfigAttribute[]
   */
  protected $configAttributes = array();

  public function setConfigAttributes($configAttributes)
  {
    $this->configAttributes = $configAttributes;
  }

  /**
   * @param ConfigAttribute $configAttribute
   */
  public function addConfigAttribute(ConfigAttribute $configAttribute)
  {
    $this->configAttributes[$configAttribute->getAttribute()] = $configAttribute;
  }

  /**
   * @return ConfigAttribute
   */
  public function getConfigAttributes()
  {
    return $this->configAttributes;
  }
}