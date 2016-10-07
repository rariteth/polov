<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

namespace argilla\ext\delivery\domain;

use argilla\ext\delivery\contracts\ICity;

class City implements ICity
{
  /** @var string города */
  private $id;

  /** @var string города */
  private $name;

  /**
   * @param null | string $id
   * @param null | string $name
   * @return City
   */
  public static function create($id = null, $name = null)
  {
    return static::createFromArray(['id' => $id, 'name' => $name]);
  }

  /**
   * @param array $data
   * @return static
   */
  public static function createFromArray($data = [])
  {
    $city = new static();
    foreach($data as $property => $value)
    {
      if(property_exists($city, $property))
        $city->{$property} = $value;
    }
    return $city;
  }

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @param mixed $id
   * @return City
   */
  public function setId($id)
  {
    $this->id = $id;
    return $this;
  }

  /**
   * @return mixed
   */
  public function getName()
  {
    return $this->name;
  }

  /**
   * @param mixed $name
   * @return City
   */
  public function setName($name)
  {
    $this->name = $name;
    return $this;
  }
}