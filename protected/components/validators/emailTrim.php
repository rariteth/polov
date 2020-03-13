<?php
class emailTrim extends CEmailValidator
{
  protected function validateAttribute($object, $attribute)
  {
    $object->$attribute = trim($object->$attribute);

    return parent::validateAttribute($object, $attribute);
  }
}