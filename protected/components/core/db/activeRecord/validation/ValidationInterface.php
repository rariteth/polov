<?php

namespace argilla\core\db\activeRecord\validation;

interface ValidationInterface
{
  public function __construct(\CActiveRecord $model);

  public function rules(): array;
}