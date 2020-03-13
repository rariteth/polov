<?php
namespace argilla\modules\paymentSystem\value;

use http\Exception\RuntimeException;

class FieldList implements \JsonSerializable
{
  private $fields = [];

  public function append(FieldSchema $field)
  {
    $this->fields[$field->getName()] = $field;
  }

  public function field(string $fieldName): ?FieldSchema
  {
    return isset($this->fields[$fieldName]) ? $this->fields[$fieldName] : null;
  }

  public function jsonSerialize()
  {
    return $this->fields;
  }

  public function getArray()
  {
    return $this->fields;
  }
}