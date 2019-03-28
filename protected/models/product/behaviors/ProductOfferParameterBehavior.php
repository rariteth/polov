<?php
class ProductOfferParameterBehavior extends CModelBehavior
{
  /**
   * @var array
   */
  protected $parameters;

  public function addParameter(ParameterDto $parameter)
  {
    if( !isset($this->parameters) )
      $this->parameters = [];

    $this->parameters[$parameter->parameterNameId] = $parameter;
  }

  /**
   * @return ParameterDto[]
   */
  public function getParameters()
  {
    if( !isset($this->parameters) )
    {
      $offerManager = new ProductOfferManager();
      $groupedParameters = $offerManager->getOfferParameters([$this->owner->id]);
      $this->parameters = Arr::get($groupedParameters, $this->owner->id, []);
    }

    return $this->parameters;
  }

  /**
   * @return ParameterDto
   */
  public function getParameter()
  {
    return Arr::reset($this->getParameters());
  }

  /**
   * @param $parameterId
   *
   * @return ParameterDto
   */
  public function getParameterById($parameterId)
  {
    return Arr::get($this->getParameters(), $parameterId);
  }

  /**
   * @param $key
   *
   * @return ParameterDto
   */
  public function getParameterByKey($key)
  {
    foreach($this->getParameters() as $parameter)
    {
      if( $parameter->key == $key )
        return $parameter;
    }

    return null;
  }

  /**
   * @param ParameterDto[] $parameters
   *
   * @return array
   */
  public function convertToCollectionParameters($parameters)
  {
    $collectionParameters = [];
    foreach($parameters as $parameter)
    {
      $collectionParameters[] = new FCollectionCustomParameter($parameter->name, $parameter->value, 'ProductOfferParam', Arr::reset($parameter->parametersIdList));
    }

    return $collectionParameters;
  }
}
