<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\ext\order\factory;

trait ConfigurationTrait
{
  public static function createFromArray(array $data)
  {
    $product = new static;
    $product->load($data);

    return $product;
  }

  public function load(array $data)
  {
    foreach( $data as $property => $value )
    {
      $setter = 'set'.ucfirst($property);
      if( method_exists($this, $setter) )
        $this->{$setter}($value);
    }

    return $this;
  }
}