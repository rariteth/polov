<?php

namespace argilla\modules\merlion\tests\components;

use argilla\modules\merlion\components\ConfigInterface;

class TestConfig implements ConfigInterface
{
  public function getClientCode(): string
  {
    return '';
  }

  public function getWsdlUrl(): string
  {
    return '';
  }

  public function getLogin(): string
  {
    return '';
  }

  public function getPassword(): string
  {
    return '';
  }

}