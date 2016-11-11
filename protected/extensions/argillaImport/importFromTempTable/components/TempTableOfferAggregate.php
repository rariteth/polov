<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TempTableOfferAggregate extends OfferAggregate
{
  /**
   * @var ParameterAggregate
   */
  protected $parameterAggregate;

  protected $config;

  public function setParameterAggregate(ParameterAggregate $parameterAggregate, $config)
  {
    $this->parameterAggregate = $parameterAggregate;
    $this->config = $config;
  }

  public function prepareData(array $data)
  {
    foreach($data as $key => $offer)
    {
      if( isset($offer['offer_id']) )
        $data[$key]['sync_id'] = $offer['offer_id'];

      $properties = $this->parameterAggregate->cutParameters($this->config, $data[$key]['parameters']);
      foreach($properties as $propertyAttribute => $value)
      {
        $data[$key][$propertyAttribute] = $value;
      }

      if( $offer['delete'] )
      {
        $data[$key]['delete'] = 1;
      }
    }

    return $data;
  }
}