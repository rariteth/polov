<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvParamConfigSection extends AbstractConfigSection
{
  public function setConfigAttributes($parameterConfigAttributes)
  {
    $preparedAttributes = array();
    foreach($parameterConfigAttributes as $key => $value)
    {
      $index = array_search($key, $this->header);

      if( $index === false  )
        continue;

      $preparedAttributes[$index] = ParamContainer::createByString($value, $key);
    }

    $this->aggregatorConfigLink->setAttributes($this->getName(), $preparedAttributes);
  }
}