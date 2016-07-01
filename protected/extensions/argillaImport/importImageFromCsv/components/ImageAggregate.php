<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ImageAggregate extends AbstractAggregate
{
  public function prepareData(array $data)
  {
    $attributes = array();

    /**
     * @var ConfigAttribute $configAttribute
     */
    foreach($this->configAttrList->getConfigAttributes() as $configAttribute)
    {
      $attributes[$configAttribute->getAttribute()] = $this->importDataProcessor->process($configAttribute, $data);
    }

    return $attributes;
  }
}