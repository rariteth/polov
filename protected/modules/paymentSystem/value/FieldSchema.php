<?php
namespace argilla\modules\paymentSystem\value;

class FieldSchema implements \JsonSerializable
{
  private $name;

  private $value;

  private $required = 0;

  private $description = '';

  public static function createFromArray(array $array)
  {
    return (new self())
      ->setName($array['name'])
      ->setDescription($array['description'])
      ->setRequired($array['required'])
      ->setValue($array['value']);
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
   *
   * @return FieldSchema
   */
  public function setName($name)
  {
    $this->name = $name;

    return $this;
  }

  /**
   * @param null $default
   *
   * @return mixed
   */
  public function getValue($default = null)
  {
    if( is_null($this->value) )
      return $default;

    return $this->value;
  }

  /**
   * @param mixed $value
   *
   * @return FieldSchema
   */
  public function setValue($value)
  {
    $this->value = $value;

    return $this;
  }

  /**
   * @return mixed
   */
  public function isRequired()
  {
    return $this->required;
  }

  /**
   * @param mixed $required
   *
   * @return FieldSchema
   */
  public function setRequired($required)
  {
    $this->required = $required;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getDescription()
  {
    return $this->description;
  }

  /**
   * @param mixed $description
   *
   * @return FieldSchema
   */
  public function setDescription($description)
  {
    $this->description = $description;

    return $this;
  }

  public function jsonSerialize()
  {
    return [
      'name' => $this->getName(),
      'value' => $this->getValue(),
      'required' => $this->isRequired() ? 1 : 0,
      'description' => $this->getDescription()
    ];
  }
}