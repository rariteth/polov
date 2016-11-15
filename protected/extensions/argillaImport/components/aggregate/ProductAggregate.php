<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ProductAggregate extends AbstractAggregate
{
  public function prepareData(array $data)
  {
    $productAttributes = array();
    foreach($this->configAttrList->getConfigAttributes() as $configAttribute)
    {
      $productAttributes[$configAttribute->getAttribute()] = $this->importDataProcessor->process($configAttribute, $data);
    }

    if( isset($productAttributes['price'], $productAttributes['price_old']) && $productAttributes['price_old'] <= $productAttributes['price'] )
      $productAttributes['price_old'] = 0;

    if( !empty($data['delete']) )
      $productAttributes['delete'] = 1;

    return $productAttributes;
  }
}