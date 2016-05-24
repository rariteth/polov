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

    foreach($this->config->getProductAttributes() as $attribute => $columnConfig)
    {
      $value = $this->preProcessValue($columnConfig, $data);
      $productAttributes[$attribute] = $this->dataFilterByAttribute($attribute, $value);
    }

    if( isset($productAttributes['price'], $productAttributes['price_old']) && $productAttributes['price_old'] <= $productAttributes['price'] )
      $productAttributes['price_old'] = 0;

    return $productAttributes;
  }
}