<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
interface InterfaceAggregatorConfig
{
  /**
   * @return InterfaceBuffer
   */
  public function createBuffer();

  public function getAttributes($attributeSectionName);

  public function setAttributes($attributeSectionName, $attributeData);
}