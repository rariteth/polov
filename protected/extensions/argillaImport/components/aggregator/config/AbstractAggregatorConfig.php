<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
abstract class AbstractAggregatorConfig
{
  /**
   * @return InterfaceBuffer
   */
  public abstract function createBuffer();

  /**
   * @return ConfigAttributeWithProperties[]
   */
  public abstract function getProductAttributes();

  public abstract function getParameterAttributes();

  /**
   * @return ConfigAttribute[]
   */
  public abstract function getAssignmentAttributes();

  public abstract function addProductAttribute(InterfaceConfigAttribute $configAttribute);

  public abstract function addAssignmentAttribute(InterfaceConfigAttribute $configAttribute);
}