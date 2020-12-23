<?php

namespace argilla\core\db\activeRecord\validation;

abstract class AbstractValidation implements ValidationInterface
{
  protected $model;

  public function __construct(\CActiveRecord $model)
  {
    $this->model = $model;
  }
}