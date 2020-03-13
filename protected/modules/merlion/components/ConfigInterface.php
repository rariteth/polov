<?php

namespace argilla\modules\merlion\components;

interface ConfigInterface
{
  public function getClientCode(): string;

  public function getWsdlUrl(): string;

  public function getLogin(): string;

  public function getPassword(): string;
}