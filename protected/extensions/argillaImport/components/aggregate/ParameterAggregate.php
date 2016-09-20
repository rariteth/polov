<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParameterAggregate extends AbstractAggregate
{
  public function prepareData(array $data)
  {
    return $data;
  }

  /**
   * @param $config ['attribute' => 'guid']
   * @param ParamContainer[] $parameters
   *
   * @return array|void
   */
  public function cutParameters($config, &$parameters)
  {
    if( empty($parameters) )
      return [];

    $cutParameters = [];

    foreach($config as $property => $guid)
    {
      foreach($parameters as $paramIndex => $paramContainer)
      {
        $propertyValue = null;
        if( $guid == $paramContainer->getParamNameSyncId() )
        {
          $cutParameters[$property] = $this->cutParameter($parameters, $paramIndex);
        }
      }
    }

    return $cutParameters;
  }

  protected function cutParameter(&$parameters, $paramIndex)
  {
    /**
     * @var ParamContainer $paramContainer
     */
    $paramContainer = Arr::cut($parameters, $paramIndex);
    return $paramContainer->getValue();
  }
}