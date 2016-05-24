<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TemporaryParameterAggregate extends ParameterAggregate
{
  public function prepareData(array $data)
  {
    /**
     * @var ParamContainer[] $parameters
     */
    $parameters = Arr::cut($data, 'parameters', array());

    $parametersData = array();
    foreach($parameters as $container)
    {
      $parametersData[] = array(
        'value' => $this->prepareParameterValue($container->getValue(), $container->getType()),
        'name' => $container->getName(),
        'type' => $container->getType()
      );
    }

    return $parametersData;
  }
}